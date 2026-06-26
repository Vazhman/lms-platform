# P5 — LMS Platform

AI-powered learning management WordPress theme with course catalog, learning paths, AI chat preview, pricing tiers, and certificate showcase.

## Stack
- WordPress + Hello Elementor child theme (`lms-theme`)
- PHP OPcache + .htaccess gzip/browser caching
- Vanilla JS (no jQuery dependency)
- Google Fonts: Space Grotesk + Inter

## Design
- **Colors**: Dark `#0F172A` · Purple `#8B5CF6` · Cyan `#06B6D4`
- **Sections**: Hero, Learning paths, Courses, AI assistant preview, Instructors, Pricing, Certificate, Footer
- **Features**: Progress bar animations, AI chat preview, 3-tier pricing, certificate badge
- **Languages**: EN / KA / RU switcher in header and footer

## Local Dev
```
docker compose up -d
# Site: http://localhost:8105
# Admin: http://localhost:8105/wp-admin
```

## Theme Location
`wp-content/themes/lms-theme/`
