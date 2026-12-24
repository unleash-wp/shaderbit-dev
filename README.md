# Shaderbit

Shaderbit by UnleashWP is a developer starter theme for every trade: you or your AI assistant copy it once and build your own website from it. It is only a starting point without automatic updates, and the architecture office in it is sample content.

The whole package, with the theme, the development setup and the instructions for AI assistants, is made by [UnleashWP](https://www.unleash-wp.com).

- Your own website, private or for your own company: free.
- Websites for clients, a product or SaaS: Enterprise License, business@unleash-wp.com.

![The start page of Shaderbit: a curved wooden stair, a large headline and two buttons](screenshot.png)

It is a block theme with large type, strong color and room for pictures. It is also an example of what Easy Fields can do. Every section is a block written only in PHP, with fields that appear in the editor by themselves.

It comes in two parts, and that is on purpose:

| Part | What it holds | What happens without it |
| --- | --- | --- |
| Theme `shaderbit-dev` | Templates, header, footer, fonts and all values in `theme.json` | The plugin works in every block theme |
| Plugin `shaderbit-dev-blocks` | Blocks, projects, the page "Company details" and patterns | Pages and posts keep their title, summary, picture and all text from blocks of WordPress. Sections and projects are gone until the plugin is active again, and administrators see a notice |

Needs a current version of WordPress and PHP and the free plugin [Easy Fields](https://www.unleash-wp.com/plugins/easy-fields).

## Install

**With the ZIP files.** Upload `shaderbit-dev.zip` under Appearance, Themes and `shaderbit-dev-blocks.zip` under Plugins.

**With Git.** In the repository the plugin is a folder of the theme, a link puts it where WordPress looks for it:

```sh
cd wp-content/themes
git clone https://github.com/unleash-wp/shaderbit-dev
cd ../plugins
ln -s ../themes/shaderbit-dev/shaderbit-dev-blocks shaderbit-dev-blocks
```

## Start in three steps

1. Activate Easy Fields, then the plugin Shaderbit Blocks, then the theme Shaderbit.
2. Fill in "Company details" in the admin menu: email, phone, address, hours.
3. Create a page and choose one of the patterns under "Shaderbit pages".

The sample content of the demo is in the repository, not in the ZIP:

```sh
wp --url=https://your.site eval-file wp-content/themes/shaderbit-dev/demo/setup.php all
```

It builds pages, projects, pictures and menus with the abilities of Easy Fields. The office, its people, the address, the phone number and the email address are invented, so replace them before anybody else sees the website. A second run only adds what is missing. Without `all` nothing is changed that is there already, and the command names what it left out: `permalinks`, `front-page`, `settings` (title, tagline and icon) and `drafts` (the examples every new WordPress has).

The portraits in the demo show real people who have nothing to do with your office. Replace them before your website goes live.

## Make it your own website

This is your theme now. Change `theme.json`, the blocks, the templates and the SCSS directly, because there is no update that could overwrite your work.

**Give it your name.** Change Theme Name, Author and Description at the top of `style.css` and put your own `screenshot.png` in its place. Leave the two license lines as they are, and keep the line "Based on Shaderbit by UnleashWP, https://www.unleash-wp.com" in the description and at the top of the README. The same line belongs in the description of the plugin when you rename it. Keep the prefix `uwp-shaderbit`. It stands in every saved block, and with another one your pages would no longer find their blocks.

**Keep the folder `shaderbit-dev`, or choose a name of your own before you set up the website.** Never shorten it to `shaderbit`, because WordPress could take it for another theme of that name and overwrite it.

**Change the look from the outside in.** Look first at `theme.json`, which holds every color, size, font and duration. Then come the shared parts in `shaderbit-dev-blocks/components/`, such as buttons and titles, and only at the end the `style.scss` of a single block. Run `npm install` once and `npm run build` after every change to SCSS.

**Let an AI assistant help.** `AGENTS.md` in this folder tells it where everything is. For new blocks, new fields or a whole website there are also the free [Easy Fields Skills](https://github.com/unleash-wp/easy-fields-skills). In Claude Code you install them with `/plugin install easy-fields --marketplace unleash-wp/easy-fields-skills`, or with `claude plugin install easy-fields@unleashwp --scope project` when you opened and trusted the folder of the theme from the repository. For other assistants see [docs/install.md](https://github.com/unleash-wp/easy-fields-skills/blob/main/docs/install.md). To change only texts, pictures and menus, a connection to your website is enough. To change the look as well, the assistant needs the folders of theme and plugin. Keep Easy Fields active, so you can still edit every field yourself.

**Fill it with your content.** By hand or with an assistant, the order is the same:

1. **Read the plan.** The ability `uwp-shaderbit/get-site-plan` lists the pages and what they are for, every block, the keys of "Company details", the menus and which sample content nobody has changed yet. It only reads and needs the right to edit pages.
2. **Name.** Settings, General: site title and tagline.
3. **Colors, font, logo.** In the Site Editor under Styles, or in `theme.json`. Keep the slugs of the colors, every block uses them.
4. **Company details.** `easy-fields/update-options-values` with the page `uwp-shaderbit`.
5. **Texts and pictures.** `easy-fields/set-block-values` changes a block on a page that is there, `easy-fields/build-page` makes a new page. Pictures go in with `easy-fields/import-media`.
6. **Menus.** `easy-fields/set-menu` with `replace`, under the names from the plan. The header shows "Main menu", the footer "Footer office", "Footer services" and "Legal".
7. **Delete what is left of the samples.** Look at the list first, then move it to the trash:

   ```sh
   wp post list --post_type=page,post,uwp_project --post_status=any --meta_key=_uwp_shaderbit_sample
   wp eval 'array_map( "wp_trash_post", get_posts( array( "post_type" => array( "page", "post", "uwp_project" ), "post_status" => "any", "meta_key" => "_uwp_shaderbit_sample", "numberposts" => -1, "fields" => "ids" ) ) );'
   ```

   A page you have changed is not in the list, because the mark leaves with the first change. Delete sample photos in the media library when no page shows them any more.

An assistant that is connected to your website can do steps 1 and 4 to 6. A request that works:

> Turn this website into the one of Hartmann Joinery, a workshop for stairs and kitchens in Bremen with four people. Read uwp-shaderbit/get-site-plan and easy-fields/get-guide first. Then change the company details, the texts of every page, the projects and the menus. Ask me for facts you do not have, such as prices, names and phone numbers, and do not invent any. At the end tell me which sample photos I still have to replace.

## Folders

| Folder | Content |
| --- | --- |
| `theme.json`, `styles/` | Every color, size, font and duration, the section colors and the variations Forge and Plain |
| `templates/`, `parts/`, `patterns/` | Templates, header, footer |
| `src/scss/` | Styles for blocks of WordPress, one file per block, built into `assets/css/` |
| `assets/js/` | Header and large view of pictures |
| `shaderbit-dev-blocks/blocks/<name>/` | One block: `block.php` describes it and its fields, `render.php` prints it, `style.scss` and `view.js` belong only to it |
| `shaderbit-dev-blocks/objects/`, `components/` | What several blocks share. Objects order things, components give them their look: title, text, button, tile, veil |
| `shaderbit-dev-blocks/inc/` | Projects, details, opening hours, structured data, helpers |

Templates and parts are HTML because WordPress reads them only that way for the Site Editor. Texts stand in `patterns/`, output and logic in `blocks/`, both in PHP.

The built files are committed, so everything runs without a build. The two ZIP files hold the sources and the tools as well, so you can change the SCSS on a website that was set up from them. Only `demo/` and `tests/` stay in the repository.

## Work on it

```sh
npm install
npm run watch    # builds the readable CSS on every change
npm run build    # also writes the small files and their versions, run it before a commit
npm run lint
npm run zip      # shaderbit-dev.zip and shaderbit-dev-blocks.zip from the last commit, only in the repository
tests/check.sh /path/to/wordpress https://your.site
```

`tests/check.sh` writes test content, so use a copy of your website and never the real one.

## Add your own block

Easy Fields finds every folder in `shaderbit-dev-blocks/blocks/` by itself.

1. `blocks/note/block.php`

   ```php
   <?php
   if ( ! defined( 'ABSPATH' ) ) {
   	exit;
   }

   return array(
   	'name'        => 'uwp-shaderbit/note',
   	'api_version' => 3,
   	'version'     => '1.0.0',
   	'title'       => __( 'Note', 'shaderbit-dev-blocks' ),
   	'description' => __( 'A short note with a line above it.', 'shaderbit-dev-blocks' ),
   	'category'    => 'unleashwp',
   	'icon'        => 'edit',
   	'edit_mode'   => 'sidebar',
   	'easy_fields' => array(
   		'text' => array(
   			'type'  => 'textarea',
   			'label' => __( 'Text', 'shaderbit-dev-blocks' ),
   		),
   	),
   	'example'     => array( 'attributes' => array( 'text' => __( 'A note.', 'shaderbit-dev-blocks' ) ) ),
   	'style'       => array( 'uwp-line', 'uwp-text', 'file:./style.css' ),
   );
   ```

2. `blocks/note/render.php`

   ```php
   <?php
   if ( ! defined( 'ABSPATH' ) ) {
   	exit;
   }

   $text = trim( $attributes['text'] ?? '' );
   if ( '' === $text ) {
   	return;
   }
   ?>
   <div <?php echo get_block_wrapper_attributes( array( 'class' => 'uwp-line' ) ); ?>>
   	<p class="uwp-text uwp-text--large"><?php echo nl2br( esc_html( $text ), false ); ?></p>
   </div>
   ```

3. `blocks/note/style.scss` only orders the parts, the look comes from the components named under `style`:

   ```scss
   @use "tools" as *;

   .wp-block-uwp-shaderbit-note {
   	padding-block-start: space(30);
   }
   ```

4. `npm run build`. The style loads only on pages with the block.

To offer the block in a pattern, add a file to `shaderbit-dev-blocks/patterns/` and a line with its title to `shaderbit-dev-blocks/inc/patterns.php`.

A block that belongs to one website only can also stand in the theme, in `blocks/<name>/`. In the plugin it survives a change of the theme.

### Where a block is edited

| `edit_mode` | Good for | Example |
| --- | --- | --- |
| `sidebar` | Up to four small fields | Section heading, Status |
| `inline` | A few short fields in the block itself | Figure |
| `panel` | Pictures, links, tabs and many fields, in a window | Hero, Boxes, Steps, Quote |

Blocks without fields, such as Page opening, show the page, the project or the company details. You edit them there.

## Colors

Change a color in `theme.json` or under Styles and it changes everywhere. A color made with `light-dark()` has two values, one for light and one for dark. Brand and Accent are the same in both, because white words stand on them.

Select a section and choose Light, Soft, Brand or Accent under Styles, they come from `styles/sections/`. Every project can have its own color, and the plugin picks dark or white words for it.

After a change of colors look at both versions of the page. Words on a photo need the veil between them, choose "Strong" for bright pictures.

## Company details in other blocks

Paragraphs and buttons can show a value from "Company details" with the Block Bindings source `uwp-shaderbit/detail` and one of the keys `claim`, `address`, `hours`, `copyright`, `inquiry_url`. When the detail is empty, the paragraph or button does not appear.

## Search engines, AI and social networks

The plugin prints a description, a preview picture and structured data for every page, all from what visitors can read there. With a known SEO plugin it prints nothing. The block "Questions and answers" is part of it. For an accordion of WordPress with real questions, switch on "Questions and answers" in its settings.

Two filters change this:

```php
// Something else already prints it.
add_filter( 'uwp_shaderbit_prints_seo', '__return_false' );

// Add a fact that only your website knows.
add_filter(
	'uwp_shaderbit_schema',
	function ( array $graph ): array {
		foreach ( $graph as $index => $entry ) {
			if ( 'ProfessionalService' === $entry['@type'] ) {
				$graph[ $index ]['foundingDate'] = '1998';
			}
		}
		return $graph;
	}
);
```

## Add an icon

Put an SVG into `shaderbit-dev-blocks/assets/icons/`, done: the block "Icon" offers it, named after its file. With Easy SVG Pro, a paid plugin, the same folder appears in its icon picker and the icon fields of Boxes and Steps become active, see [icon collections](https://support.unleash-wp.com/en/guides/easy-svg-pro/collections) in its documentation.

A folder in there is a set of its own in the picker, without any code. `ai-labels` holds the AI signs of the EU, dark and light. Their form and colors stay as they are, and screen readers hear their words.

## Page cache

Every page can come from a page cache. Nothing in it belongs to one visitor, and the browser itself works out whether you are open and whether the notice is over. The theme has no page cache of its own, your host or a plugin does that better.

The address of every style and script ends in a version made from its content, such as `?ver=b49cf6ca13bd`. The browser may keep them for a year:

```apache
<If "%{QUERY_STRING} =~ /(^|&)ver=/">
	Header set Cache-Control "public, max-age=31536000, immutable"
</If>
```

```nginx
location ~* \.(css|js)$ {
	if ($arg_ver) {
		add_header Cache-Control "public, max-age=31536000, immutable";
	}
}
```

With `define( 'SCRIPT_DEBUG', true );` in `wp-config.php` you get the readable files. `npm run build` writes the small ones.

## Photo credit and AI

Open a picture in the media library and fill in "Photo credit" or "AI". The picture then shows a small sign with the name, and the official AI sign of the EU stands on it all the time. A file that already says in its IPTC data that AI made it is marked when you upload it. Your own block prints the same with `uwp_shaderbit_credit( $id )` inside the frame of the picture, never inside a link.

## Common mistakes

- **A change in SCSS does not show.** `npm run watch` builds the readable files. Visitors get the small ones, so run `npm run build`, or set `SCRIPT_DEBUG` while you work.
- **A new block does not appear.** Its folder needs both `block.php` and `render.php`, and the name in `block.php` has to be new.
- **A menu does not show.** The theme finds menus by their name, see "Make it your own website".
- **A color is wrong in dark mode.** Its value needs `light-dark()`, or a color that works on both.

## Several websites

One website needs no child theme. If you build several on the same base, keep this theme as it is and put what differs into a child theme for each of them. It can replace every template, part and pattern and all values of `theme.json`, and it can bring its own blocks in `blocks/`.

## Without Easy Fields

Visitors see the same pages as before: Shaderbit Blocks registers its blocks itself when Easy Fields is off. Only the fields to edit them are missing, so the editor shows those sections as unknown blocks. Leave them as they are, the stored values come back with Easy Fields.

## License

- Your own website, private or for your own company: free.
- Websites for clients, a product or SaaS: Enterprise License, business@unleash-wp.com.

The UnleashWP Starter Theme License in `LICENSE.md` has the full text. It also covers the development setup and the instructions for AI assistants, and it says what you may not publish.

The PHP code that runs inside WordPress may also be used on its own under the GNU General Public License, version 2 or later, see `licenses/GPL-2.0.txt`. Page layouts, texts, demo content, scripts and tests are not part of that. Fonts and libraries keep their own licenses and are listed in `THIRD-PARTY.md`, the photos of the demo in `demo/credits.php`.

UnleashWP® is a registered trademark in Germany.
