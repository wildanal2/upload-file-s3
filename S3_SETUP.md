# S3 Configuration Setup

## Required Environment Variables

Add these variables to your `.env` file:

```env
# Set filesystem disk to S3
FILESYSTEM_DISK=s3

# S3/Neo Cloud Object Storage Configuration
AWS_ACCESS_KEY_ID='your_access_key_here'
AWS_SECRET_ACCESS_KEY='your_secret_key_here'
AWS_DEFAULT_REGION=idn
AWS_ENDPOINT="https://xxxx.id"
AWS_BUCKET=your-bucket-name
AWS_BUCKET_URL="https://xxxx.id/your-bucket-name"
AWS_URL="https://xxxx.id"
AWS_USE_PATH_STYLE_ENDPOINT=true
```

## Your Current Configuration

Based on your provided credentials:

```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=''
AWS_SECRET_ACCESS_KEY=''
AWS_DEFAULT_REGION=idn
AWS_ENDPOINT="https://xxxx.id"
AWS_BUCKET=dev-uco-pickup
AWS_BUCKET_URL="https://xxxx.id/dev-uco-pickup"
AWS_URL="https://xxxx.id"
AWS_USE_PATH_STYLE_ENDPOINT=true
```

## Required Composer Package

Make sure you have the AWS SDK installed:

```bash
composer require league/flysystem-aws-s3-v3
```

## Bucket Permissions

Ensure your S3 bucket has the following permissions:
- `s3:GetObject` - To read files
- `s3:PutObject` - To upload files
- `s3:DeleteObject` - To delete files
- `s3:ListBucket` - To list files

## Testing the Configuration

After updating your `.env` file, test the upload functionality:

1. Clear config cache: `php artisan config:clear`
2. Visit the gallery page and try uploading an image
3. Check if the image appears in your S3 bucket

## Troubleshooting

- If uploads fail, check your bucket permissions
- Verify your credentials are correct
- Ensure the bucket exists and is accessible
- Check Laravel logs: `php artisan pail`
