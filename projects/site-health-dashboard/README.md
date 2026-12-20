# Site Health Dashboard

A small admin plugin that adds a **Site Overview** page with published post and page counts.

## Install

Copy this directory to `wp-content/plugins/site-health-dashboard/`, then activate **Site Health Dashboard** in **Plugins**. The page appears under **Dashboard** for users with the `manage_options` capability.

## Implementation notes

Uses a capability check before rendering and escapes translated text and count values. This is a focused demo, not a replacement for WordPress Site Health.
