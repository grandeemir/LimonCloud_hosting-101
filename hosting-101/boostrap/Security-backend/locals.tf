resource "random_id" "bucket_suffix" {
   byte_length = 4
 }

locals {
  bucket_name = "${var.project_name}-terraform-state-${random_id.bucket_suffix.hex}"

  common_tags = merge(
    {
      Project     = var.project_name
      Component   = "terraform-backend"
      Environment = "shared"
      ManagedBy   = "terraform-bootstrap"
    },
    var.additional_tags
  )
}