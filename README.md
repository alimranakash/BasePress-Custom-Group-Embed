# BasePress Custom Group Embed

A WordPress plugin that allows you to embed BasePress groups and subsection tiles on any page with original layout, styling, icons, and links.

## Features

- **Article Lists**: Display articles from a specific BasePress section
- **Subsection Tiles**: Display child subsections as responsive tiles
- **Responsive Design**: Automatically adapts to different screen sizes
- **BasePress Integration**: Uses original BasePress styling and icons
- **Easy to Use**: Simple shortcodes with copy buttons in admin

## Shortcodes

### 1. Article List Shortcode

Display articles from a specific section:

```
[bp_group slug="section-slug"]
```

**Example:**
```
[bp_group slug="victaulic-tools-for-revit"]
```

### 2. Subsection Tiles Shortcode

Display child subsections as responsive tiles:

```
[bp_group_tiles slug="parent-section-slug"]
```

**Examples:**
```
[bp_group_tiles slug="victaulic-tools-for-revit"]
[bp_group_tiles slug="victaulic-tools-for-autocad"]
[bp_group_tiles slug="victaulic-tools-for-bricscad"]
```

**Optional Parameters:**
- `columns="3"` - Number of columns on desktop (default: 3)

```
[bp_group_tiles slug="section-slug" columns="2"]
```

## Responsive Layout

### Subsection Tiles
- **Desktop**: 3 tiles per row (default)
- **Tablet**: 2 tiles per row
- **Mobile**: 1 tile per row

### Article Lists
- Maintains BasePress responsive behavior

## Admin Interface

When viewing BasePress sections in the admin area, you'll see shortcode generators with copy buttons for both:
- **Articles List**: For displaying individual articles
- **Subsection Tiles**: For displaying child subsections as tiles

## Styling

The plugin automatically inherits BasePress styling and includes additional CSS for:
- Responsive tile grids
- Hover effects
- Icon integration
- Mobile optimization

## Use Cases

### Article Lists
Perfect for:
- FAQ sections
- Documentation pages
- Knowledge base articles
- Step-by-step guides

### Subsection Tiles
Perfect for:
- Category overviews
- Topic navigation
- Service sections
- Product categories

## Installation

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin through the WordPress admin
3. Use the shortcodes on any page or post
4. Copy shortcodes from the BasePress admin sections page

## Requirements

- WordPress 5.0+
- BasePress plugin (free or premium)
- PHP 7.0+

## Changelog

### Version 1.1
- Added subsection tiles functionality
- Added responsive grid system
- Enhanced admin interface with dual shortcode options
- Improved mobile responsiveness

### Version 1.0
- Initial release
- Article list shortcode functionality
- BasePress integration
