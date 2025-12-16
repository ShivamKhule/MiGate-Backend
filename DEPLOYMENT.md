# Deployment Guide

This guide explains how to deploy the MyGate backend to different environments.

## Local Development

For local development, the application should work out of the box with the default configuration:

1. Clone the repository
2. Run `composer install`
3. Set up your local database
4. Configure the `.env` file with your local database credentials
5. Serve the application from the `public` directory

## Hostinger Deployment

### Manual Deployment

1. Upload all files to your Hostinger account in the `/public_html/backend/` directory
2. Create a MySQL database in Hostinger's hPanel
3. Import the database schema from `database/mygate_complete.sql`
4. Update the `.env` file with your Hostinger database credentials:
   ```
   DB_HOST=your_hostinger_db_host
   DB_NAME=your_hostinger_db_name
   DB_USER=your_hostinger_db_user
   DB_PASS=your_hostinger_db_password
   ```
5. Ensure the `vendor/` directory is uploaded (run `composer install` locally before uploading)

### Automatic Deployment with GitHub Actions

1. Fork this repository or use it as-is
2. In your Hostinger account, set up the following secrets in your GitHub repository:
   - `HOSTINGER_FTP_SERVER` - Your Hostinger FTP server
   - `HOSTINGER_FTP_USERNAME` - Your Hostinger FTP username
   - `HOSTINGER_FTP_PASSWORD` - Your Hostinger FTP password
3. Push to the `main` branch to trigger automatic deployment

## Environment Configuration

The application automatically detects the environment and adjusts its behavior accordingly:

- **Local Development**: Detected by default when not on Hostinger
- **Hostinger Production**: Automatically detected when hosted on Hostinger domains

## Database Migration

When deploying to a new environment:

1. Create a new MySQL database
2. Import the SQL schema from `database/mygate_complete.sql`
3. Update the `.env` file with the new database credentials

## Testing the Deployment

After deployment, test that the API is working correctly:

```
GET https://yourdomain.com/backend/api/test
GET https://yourdomain.com/backend/api/health
```

These endpoints should return success responses indicating that the API is properly configured.