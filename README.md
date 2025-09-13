# Digital Nature - site theme
This template provides a theme that you can update for your site.

## Usage
You first need to navigate to the `themes` directory in your WordPress install

### Create theme directory using this template
Replace `thisthemename` with a name unique to this site
```bash
composer create-project digital-nature/wordpress-child-theme thisthemename
```

### Updating names in the theme
The `functions.php` file contains `thistheme` in each of the includes, you should rename this to something that fits with your theme name

### Complex functionality
The autoloader is setup to load classes from the `src` directory in this theme. You will need to add this directory, but you will also need to update the package name in `composer.json` and run `composer update`
