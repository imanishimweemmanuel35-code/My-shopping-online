# Product Upload Setup Guide

## Issue: "No Image" When Uploading Products

Your upload system is now configured to support high-quality images and videos. Follow these steps to complete the setup:

## Step 1: Add Video Column to Database

Run this SQL command in phpMyAdmin:

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Select the `eshopping` database
3. Click on the "SQL" tab
4. Copy and paste this command:

```sql
ALTER TABLE products ADD COLUMN video VARCHAR(255) AFTER image;
```

5. Click "Go" to execute

**OR** you can import the file `add_video_column.sql` directly.

## Step 2: Verify Uploads Folder

The uploads folder already exists at: `uploads/`

To verify it's working:
1. Open your browser and go to: `http://localhost/E-shopping/test_upload.php`
2. Check if the folder is writable
3. If there are any errors, follow the instructions shown on that page

## Step 3: Test Product Upload

1. Login as a seller:
   - Email: seller@test.com
   - Password: seller123

2. Go to Seller Dashboard
3. Try uploading a product with:
   - High-quality image (up to 50MB)
   - OR a video (up to 100MB)
   - OR both!

## Supported Formats

### Images (Max 50MB):
- JPG/JPEG
- PNG
- GIF
- WEBP
- BMP

### Videos (Max 100MB):
- MP4
- AVI
- MOV
- WMV
- FLV
- MKV
- WEBM

## Features Now Available

1. **High-Quality Image Upload**: Upload images up to 50MB
2. **Video Upload**: Upload product videos up to 100MB
3. **Edit Products**: Update images and videos on existing products
4. **Auto-Display**: Videos show with HTML5 player on product pages
5. **Auto-Folder Creation**: Uploads folder is created automatically if missing

## Troubleshooting

### If images still don't show:

1. **Check database**: Make sure you ran the SQL command to add the video column
2. **Check uploads folder**: Run `test_upload.php` to verify folder permissions
3. **Check file size**: Make sure your image/video is within the size limits
4. **Check PHP settings**: Your `.htaccess` file is configured, but your server's PHP.ini might override it

### If upload fails:

1. Check that the file format is supported
2. Verify the file size is within limits
3. Make sure the uploads folder has write permissions
4. Check PHP error logs for detailed error messages

## What Was Fixed

- Enhanced upload handler to support high-quality images (50MB)
- Added video upload support (100MB)
- Created `.htaccess` to increase PHP upload limits
- Updated seller dashboard to handle both images and videos
- Updated edit product page to support video uploads
- Modified products page to display videos with HTML5 player
- Added automatic uploads folder creation

## Next Steps

After completing Step 1 (adding video column), you should be able to:
- Upload products with high-quality images
- Upload products with videos
- Edit existing products and add/update media
- View products with videos on the products page
