resource "random_id" "config_bucket_suffix" {
  byte_length = 4
}

resource "aws_s3_bucket" "config_bucket" {
  bucket = local.config_bucket_name
  tags   = local.tags
}

resource "aws_s3_bucket_versioning" "config_bucket" {
  bucket = aws_s3_bucket.config_bucket.id

  versioning_configuration {
    status = "Enabled"
  }
}

resource "aws_s3_bucket_server_side_encryption_configuration" "config_bucket" {
  bucket = aws_s3_bucket.config_bucket.id

  rule {
    apply_server_side_encryption_by_default {
      sse_algorithm = "AES256"
    }
  }
}

resource "aws_s3_bucket_lifecycle_configuration" "config_bucket" {
  bucket = aws_s3_bucket.config_bucket.id

  rule {
    id     = "noncurrent-version-glacier-transition"
    status = "Enabled"

    noncurrent_version_transition {
      noncurrent_days = var.noncurrent_version_glacier_transition_days
      storage_class   = "GLACIER"
    }
  }

  depends_on = [aws_s3_bucket_versioning.config_bucket]
}

resource "aws_s3_bucket_ownership_controls" "config_bucket" {
  bucket = aws_s3_bucket.config_bucket.id

  rule {
    object_ownership = "BucketOwnerEnforced"
  }
}

resource "aws_s3_bucket_public_access_block" "config_bucket" {
  bucket = aws_s3_bucket.config_bucket.id

  block_public_acls       = true
  block_public_policy     = true
  ignore_public_acls      = true
  restrict_public_buckets = true
}

data "aws_iam_policy_document" "config_bucket_policy" {
  # 1. HTTP (şifresiz) erişimleri engelle
  statement {
    sid    = "DenyInsecureTransport"
    effect = "Deny"

    principals {
      type        = "*"
      identifiers = ["*"]
    }

    actions = ["s3:*"]
    resources = [
      aws_s3_bucket.config_bucket.arn,
      "${aws_s3_bucket.config_bucket.arn}/*",
    ]

    condition {
      test     = "Bool"
      variable = "aws:SecureTransport"
      values   = ["false"]
    }
  }

  # ---------------------------------------------------------------------------
  # AWS Config İzinleri
  # ---------------------------------------------------------------------------
  statement {
    sid    = "AWSConfigBucketPermissionsCheck"
    effect = "Allow"

    principals {
      type        = "Service"
      identifiers = ["config.amazonaws.com"]
    }

    actions   = ["s3:GetBucketAcl"]
    resources = [aws_s3_bucket.config_bucket.arn]

    condition {
      test     = "StringEquals"
      variable = "aws:SourceAccount"
      values   = local.config_source_account_ids
    }
  }

  statement {
    sid    = "AWSConfigBucketExistenceCheck"
    effect = "Allow"

    principals {
      type        = "Service"
      identifiers = ["config.amazonaws.com"]
    }

    actions = [
      "s3:ListBucket",
      "s3:GetBucketLocation",
    ]
    resources = [aws_s3_bucket.config_bucket.arn]

    condition {
      test     = "StringEquals"
      variable = "aws:SourceAccount"
      values   = local.config_source_account_ids
    }
  }

  dynamic "statement" {
    for_each = toset(local.config_source_account_ids)

    content {
      sid    = "AWSConfigBucketDelivery${statement.value}"
      effect = "Allow"

      principals {
        type        = "Service"
        identifiers = ["config.amazonaws.com"]
      }

      actions   = ["s3:PutObject"]
      resources = ["${aws_s3_bucket.config_bucket.arn}/AWSLogs/${statement.value}/Config/*"]

      condition {
        test     = "StringEquals"
        variable = "aws:SourceAccount"
        values   = [statement.value]
      }
    }
  }

  # ---------------------------------------------------------------------------
  # AWS CloudTrail İzinleri
  # ---------------------------------------------------------------------------
  statement {
    sid    = "AWSCloudTrailAclCheck"
    effect = "Allow"

    principals {
      type        = "Service"
      identifiers = ["cloudtrail.amazonaws.com"]
    }

    actions   = ["s3:GetBucketAcl"]
    resources = [aws_s3_bucket.config_bucket.arn]

    condition {
      test     = "StringEquals"
      variable = "aws:SourceAccount"
      values   = local.config_source_account_ids
    }
  }

  dynamic "statement" {
    for_each = toset(local.config_source_account_ids)

    content {
      sid    = "AWSCloudTrailWrite${statement.value}"
      effect = "Allow"

      principals {
        type        = "Service"
        identifiers = ["cloudtrail.amazonaws.com"]
      }

      actions   = ["s3:PutObject"]
      resources = ["${aws_s3_bucket.config_bucket.arn}/AWSLogs/${statement.value}/*"]

      condition {
        test     = "StringEquals"
        variable = "aws:SourceAccount"
        values   = [statement.value]
      }
    }
  }

  statement {
    sid    = "AWSCloudTrailOrgWrite"
    effect = "Allow"

    principals {
      type        = "Service"
      identifiers = ["cloudtrail.amazonaws.com"]
    }

    actions   = ["s3:PutObject"]
    resources = ["${aws_s3_bucket.config_bucket.arn}/AWSLogs/o-xxxxxxxxxx/*"] # Kendi Organization ID'n

    condition {
      test     = "StringEquals"
      variable = "aws:SourceAccount"
      values   = ["TRAIL_SAHIBI_HESAP_ID"] # Trail'in oluşturulduğu Mgmt veya Security hesap ID'si
    }
  }
}

resource "aws_s3_bucket_policy" "config_bucket" {
  bucket = aws_s3_bucket.config_bucket.id
  policy = data.aws_iam_policy_document.config_bucket_policy.json
}