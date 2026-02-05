#!/bin/bash

# Production Environment Setup Script for Goridez
# Run this once on your VPS

echo "Setting up Laravel production environment for Goridez..."

# Navigate to your app directory
cd /var/www/html/app

# Create production .env from example
cp .env.example .env

# Generate application key
php artisan key:generate

# Set production values
sed -i 's/APP_ENV=local/APP_ENV=production/' .env
sed -i 's/APP_DEBUG=true/APP_DEBUG=false/' .env
sed -i 's/APP_URL=http:\/\/localhost/APP_URL=https:\/\/www.goridez.com/' .env
sed -i 's/APP_NAME=.*/APP_NAME=Goridez/' .env

# Set database credentials
read -p "Enter database name: " db_name
read -p "Enter database username: " db_user
read -s -p "Enter database password: " db_pass
echo

sed -i "s/DB_DATABASE=.*/DB_DATABASE=$db_name/" .env
sed -i "s/DB_USERNAME=.*/DB_USERNAME=$db_user/" .env
sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=$db_pass/" .env

# Set mail configuration
read -p "Enter mail host: " mail_host
read -p "Enter mail port: " mail_port
read -p "Enter mail username: " mail_user
read -s -p "Enter mail password: " mail_pass
echo
read -p "Enter mail encryption (tls/ssl): " mail_encryption

sed -i "s/MAIL_HOST=.*/MAIL_HOST=$mail_host/" .env
sed -i "s/MAIL_PORT=.*/MAIL_PORT=$mail_port/" .env
sed -i "s/MAIL_USERNAME=.*/MAIL_USERNAME=$mail_user/" .env
sed -i "s/MAIL_PASSWORD=.*/MAIL_PASSWORD=$mail_pass/" .env
sed -i "s/MAIL_ENCRYPTION=.*/MAIL_ENCRYPTION=$mail_encryption/" .env

# Set Google OAuth credentials
read -p "Enter Google Client ID: " google_id
read -s -p "Enter Google Client Secret: " google_secret
echo
read -p "Enter Google Redirect URI: " google_redirect
read -p "Enter Google Drive Refresh Token: " google_refresh
read -p "Enter Google Drive Folder ID: " google_folder

sed -i "s/GOOGLE_CLIENT_ID=.*/GOOGLE_CLIENT_ID=$google_id/" .env
sed -i "s/GOOGLE_CLIENT_SECRET=.*/GOOGLE_CLIENT_SECRET=$google_secret/" .env
sed -i "s|GOOGLE_REDIRECT=.*|GOOGLE_REDIRECT=$google_redirect|" .env
sed -i "s/GOOGLE_DRIVE_REFRESH_TOKEN=.*/GOOGLE_DRIVE_REFRESH_TOKEN=$google_refresh/" .env
sed -i "s/GOOGLE_DRIVE_FOLDER=.*/GOOGLE_DRIVE_FOLDER=$google_folder/" .env

# Set Razorpay credentials
read -p "Enter Razorpay Key: " razorpay_key
read -s -p "Enter Razorpay Secret: " razorpay_secret
echo
read -s -p "Enter Razorpay Webhook Secret: " razorpay_webhook
echo

sed -i "s/RAZORPAY_KEY =.*/RAZORPAY_KEY =$razorpay_key/" .env
sed -i "s/RAZORPAY_SECRET =.*/RAZORPAY_SECRET =$razorpay_secret/" .env
sed -i "s/RAZORPAY_WEBHOOK_SECRET =.*/RAZORPAY_WEBHOOK_SECRET =$razorpay_webhook/" .env

# Set Meilisearch key
read -s -p "Enter Meilisearch Master Key: " meili_key
echo

sed -i "s/MEILISEARCH_KEY=.*/MEILISEARCH_KEY=$meili_key/" .env

# Generate Reverb keys
reverb_id=$(openssl rand -hex 16)
reverb_key=$(openssl rand -hex 32)
reverb_secret=$(openssl rand -hex 32)

sed -i "s/REVERB_APP_ID=.*/REVERB_APP_ID=$reverb_id/" .env
sed -i "s/REVERB_APP_KEY=.*/REVERB_APP_KEY=$reverb_key/" .env
sed -i "s/REVERB_APP_SECRET=.*/REVERB_APP_SECRET=$reverb_secret/" .env

 

# Set Slack webhook if needed
read -p "Do you want to configure Slack notifications? (y/n): " configure_slack
if [ "$configure_slack" = "y" ]; then
    read -p "Enter Slack Webhook URL: " slack_url
    sed -i "s|SLACK_URL =.*|SLACK_URL =$slack_url|" .env
fi

# Set proper permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Install dependencies
composer install --no-dev --optimize-autoloader
npm ci
npm run build

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

 

# Reload supervisor
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl restart all

echo "Production environment setup complete!"
echo "Don't forget to:"
echo "1. Add your SSH public key to GitHub deploy keys"
echo "2. Set up your GitHub secrets"
echo "3. Verify all environment variables are correctly set in .env"