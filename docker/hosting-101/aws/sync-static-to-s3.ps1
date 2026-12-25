<#
.SYNOPSIS
  Sync hosting-101 static theme assets (and optionally WordPress core wp-includes static files)
  to Amazon S3 with 1-year immutable Cache-Control headers for Amazon CloudFront.
.EXAMPLE
  .\aws\sync-static-to-s3.ps1 -BucketName hosting-101-static -Region eu-central-1
.EXAMPLE
  .\aws\sync-static-to-s3.ps1 -BucketName hosting-101-static -Region eu-central-1 -IncludeWpIncludes -DistributionId E1234567890ABC
#>
param(
    [Parameter(Mandatory = $true)]
    [string]$BucketName,

    [string]$Region         = "eu-central-1",
    [string]$DistributionId = "",
    [switch]$IncludeWpIncludes,
    [string]$ImageName      = "hosting-101-wp:latest"
)

$ErrorActionPreference = "Stop"

$ThemeAssetsLocal = Join-Path $PSScriptRoot "..\wp-content\themes\hosting-101\assets"
$ThemeStyleLocal  = Join-Path $PSScriptRoot "..\wp-content\themes\hosting-101\style.css"

if (-not (Test-Path $ThemeAssetsLocal)) {
    throw "Tema assets klasoru bulunamadi: $ThemeAssetsLocal"
}

$CacheHeader = "public, max-age=31536000, immutable"

Write-Host "1/3 Tema statik dosyalari S3'e yukleniyor: s3://$BucketName/wp-content/themes/hosting-101/assets/" -ForegroundColor Cyan
aws s3 sync $ThemeAssetsLocal "s3://$BucketName/wp-content/themes/hosting-101/assets/" `
    --region $Region `
    --delete `
    --cache-control $CacheHeader

aws s3 cp $ThemeStyleLocal "s3://$BucketName/wp-content/themes/hosting-101/style.css" `
    --region $Region `
    --cache-control $CacheHeader `
    --content-type "text/css; charset=utf-8"

if ($IncludeWpIncludes) {
    Write-Host "2/3 WordPress core /wp-includes/ statik dosyalari Docker imajindan cikarilip S3'e yukleniyor..." -ForegroundColor Cyan
    $TempDir = Join-Path ([System.IO.Path]::GetTempPath()) ("h101-wp-includes-" + [Guid]::NewGuid().ToString("N"))
    New-Item -ItemType Directory -Path $TempDir | Out-Null
    try {
        $Cid = (docker create $ImageName).Trim()
        try {
            docker cp "${Cid}:/var/www/html/wp-includes" "$TempDir\wp-includes"
        } finally {
            docker rm $Cid | Out-Null
        }

        # Yalnizca statik dosyalar (CSS, JS, font, gorseller) yuklenir; PHP dosyalari haric tutulur
        aws s3 sync "$TempDir\wp-includes" "s3://$BucketName/wp-includes/" `
            --region $Region `
            --exclude "*.php" `
            --exclude "*.php.*" `
            --cache-control $CacheHeader
    } finally {
        Remove-Item -Recurse -Force $TempDir -ErrorAction SilentlyContinue
    }
} else {
    Write-Host "2/3 /wp-includes/ atlandi (dahil etmek icin -IncludeWpIncludes ekleyin)." -ForegroundColor DarkGray
}

if ($DistributionId -ne "") {
    Write-Host "3/3 CloudFront onbellegi temizleniyor ($DistributionId)..." -ForegroundColor Cyan
    aws cloudfront create-invalidation `
        --distribution-id $DistributionId `
        --paths "/wp-content/themes/hosting-101/*" "/wp-includes/*" | Out-Null
} else {
    Write-Host "3/3 CloudFront invalidation atlandi (gerekirse -DistributionId parametresi verin; dosya versiyon hash'leri otomatik guncellenir)." -ForegroundColor DarkGray
}

Write-Host "Tamamlandi! Statik dosyalar S3 uzerinde CloudFront icin hazir." -ForegroundColor Green
