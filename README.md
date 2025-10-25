# Film Night Picker WordPress Template

This repository contains everything you need to add the **Film Night Picker** page to a WordPress site. You can either import a ready-to-publish page using the included WXR export file or, if you prefer working at the theme level, drop in the PHP page template.

## What's included

- `film-night.wxr` — a WordPress eXtended RSS (WXR) export that installs the Film Night Picker page (HTML, CSS, and JavaScript included) through the standard **Tools → Import** flow. This is the quickest option and fixes the previous issue where WordPress reported the file wasn't a valid WXR export.
- `film-night.php` — an optional traditional page template for developers who want to place the template directly inside a theme or child theme.

## Option A: Import the ready-made page (recommended)
1. Download the `film-night.wxr` file.
2. In the WordPress admin dashboard, go to **Tools → Import**.
3. If the WordPress importer isn't installed yet, click **Install Now** under **WordPress** and then **Run Importer**.
4. Upload `film-night.wxr`, assign the page to an author, and complete the import. WordPress creates a published page titled *Film Night Picker* containing the full layout, styling, and interactive script.
5. Visit **Pages** to adjust the title, slug, or page status if desired. The movie picker is ready to use immediately.

## Option B: Install the PHP page template
1. Download the `film-night.php` file from this repository.
2. Place the file in your active theme's root directory (e.g., `wp-content/themes/your-child-theme/`).
   - If you're using a block theme, you can instead place the file in the `templates/` directory.
3. If you're developing locally, commit or upload the file to your hosting environment.

## Creating the Page in WordPress (for the PHP template)
1. In the WordPress admin dashboard, go to **Pages → Add New**.
2. Set a title (for example, "Film Night Picker").
3. In the **Template** dropdown (usually in the **Page Attributes** or **Template** panel), choose **Film Night Picker**.
4. Publish the page and view it on the front end. The picker UI, styling, and JavaScript functionality are already embedded in the template, so no extra setup is required.

## Customization Tips
- Whether you imported the page or installed the template, the movie data lives in the `filmData` object inside the `<script>` block. Update the title, description, or streaming platform entries to suit your queue.
- Styling uses CSS custom properties near the top of the `<style>` block. Adjust colors, fonts, or spacing there for a different look.
- If you prefer to enqueue scripts and styles separately, you can extract the inline `<style>` and `<script>` into dedicated files and include them via `functions.php` (for the PHP template) or enqueue them through a small plugin/snippet (for the imported page).

## Troubleshooting
- WordPress saying the file isn't a WXR export? Make sure you're uploading `film-night.wxr` on the import screen. The PHP template cannot be imported through Tools → Import.
- If the PHP template does not appear in the page editor, confirm the file header comment (`Template Name: Film Night Picker`) is intact and that the file resides in the active theme directory.
- Browser caching can prevent recent changes from showing. Clear your cache or hard-refresh the page after updates.

## License
This project is provided without a specific license. Feel free to adapt it for personal use.
