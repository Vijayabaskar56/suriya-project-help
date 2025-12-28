# Construz WordPress Theme - Running Locally

## Access the Site
- **WordPress URL**: http://localhost:8080
- **WordPress Admin**: http://localhost:8080/wp-admin

## Default Login Credentials
- **Username**: admin
- **Password**: (Set during WordPress installation - you'll be prompted on first visit)

## Database Credentials (for reference)
- **DB Name**: wordpress
- **DB User**: wordpress
- **DB Password**: wordpress
- **DB Host**: db

## Available Themes
- Construz (installed and ready)
- Construz Child Theme (installed and ready)

## Installed Plugins
- Construz Core (installed and ready)

## Docker Commands
```bash
# Start the containers
docker-compose up -d

# Stop the containers
docker-compose down

# View logs
docker-compose logs -f

# Restart containers
docker-compose restart
```

## Theme Documentation
Extract and read `Documentation.zip` for detailed setup instructions.

## Import Demo Data
Demo data is available in the `demo-data/` directory. Import it through WordPress Admin > Tools > Import after setup.
