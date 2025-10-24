# Film Night Picker WordPress Template

This repository contains a single-page WordPress template (`film-night.php`) that helps two people choose a movie by selecting a mood and preferred runtime. The page displays curated recommendations and lets you cycle through additional suggestions without leaving the page.

## Prerequisites
- A WordPress site where you can add custom page templates (typically by editing a child theme).
- Access to the theme directory via FTP/SFTP or the WordPress file editor.

## Installation
1. Download the `film-night.php` file from this repository.
2. Place the file in your active theme's root directory (e.g., `wp-content/themes/your-child-theme/`).
   - If you're using a block theme, you can instead place the file in the `templates/` directory.
3. If you're developing locally, commit or upload the file to your hosting environment.

## Creating the Page in WordPress
1. In the WordPress admin dashboard, go to **Pages → Add New**.
2. Set a title (for example, "Film Night Picker").
3. In the **Template** dropdown (usually in the **Page Attributes** or **Template** panel), choose **Film Night Picker**.
4. Publish the page and view it on the front end. The picker UI, styling, and JavaScript functionality are already embedded in the template, so no extra setup is required.

## Customization Tips
- The list of movie recommendations lives inside the JavaScript section at the bottom of `film-night.php`. Update the `movieSuggestions` array to tailor the list to your tastes.
- Styling uses CSS custom properties near the top of the `<style>` block. Adjust colors, fonts, or spacing there for a different look.
- If you prefer to enqueue scripts and styles separately, you can extract the inline `<style>` and `<script>` into dedicated files and include them via `functions.php`.

## Troubleshooting
- If the template does not appear in the page editor, confirm the file header comment (`Template Name: Film Night Picker`) is intact and that the file resides in the active theme directory.
- Browser caching can prevent recent changes from showing. Clear your cache or hard-refresh the page after updates.

## License
This project is provided without a specific license. Feel free to adapt it for personal use.
