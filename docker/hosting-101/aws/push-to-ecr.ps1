<#
.SYNOPSIS
  Build, tag, and push the immutable hosting-101 WordPress Docker image (linux/amd64) to AWS ECR.
.EXAMPLE
  .\aws\push-to-ecr.ps1 -Region us-east-1 -RepoName hosting-101-wp -Tag 2.0.27
#>
param(
    [string]$Region   = "us-east-1",
    [string]$RepoName = "hosting-101-wp",
    [string]$Tag      = "2.0.27"
)

$ErrorActionPreference = "Stop"

$AccountId = (aws sts get-caller-identity --query Account --output text).Trim()
if (-not $AccountId) {
    throw "AWS CLI oturumu bulunamadi. Once 'aws configure' veya SSO girisi yapin."
}

$Registry = "$AccountId.dkr.ecr.$Region.amazonaws.com"
$RepoUri  = "$Registry/$RepoName"

Write-Host "1/4 ECR deposu kontrol ediliyor: $RepoUri" -ForegroundColor Cyan
aws ecr describe-repositories --repository-names $RepoName --region $Region 2>$null | Out-Null
if ($LASTEXITCODE -ne 0) {
    aws ecr create-repository --repository-name $RepoName --region $Region --image-scanning-configuration scanOnPush=true | Out-Null
}

Write-Host "2/4 AWS ECR girisi yapiliyor..." -ForegroundColor Cyan
aws ecr get-login-password --region $Region | docker login --username AWS --password-stdin $Registry

Write-Host "3/4 Production image derleniyor (linux/amd64)..." -ForegroundColor Cyan
docker build --platform linux/amd64 -t "${RepoName}:${Tag}" -t "${RepoName}:latest" .

Write-Host "4/4 Image etiketlenip ECR'a yukleniyor..." -ForegroundColor Cyan
docker tag "${RepoName}:${Tag}" "${RepoUri}:${Tag}"
docker tag "${RepoName}:latest" "${RepoUri}:latest"
docker push "${RepoUri}:${Tag}"
docker push "${RepoUri}:latest"

Write-Host "Tamamlandi! ECS Task Definition image URI:" -ForegroundColor Green
Write-Host "  ${RepoUri}:${Tag}" -ForegroundColor Yellow
Write-Host "  ${RepoUri}:latest" -ForegroundColor Yellow
