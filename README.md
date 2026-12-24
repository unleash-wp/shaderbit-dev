# Shaderbit | AI Agent Friendly WordPress Starter Theme

**Shaderbit is a WordPress starter theme that AI agents understand, built with [Easy Fields](https://www.unleash-wp.com/plugins/easy-fields) and [Easy SVG Pro](https://www.unleash-wp.com/en/plugins/easy-svg-pro/).** Tell your agent about your company, and it turns the theme into your own website.

| Built with | Why it helps you and your agent |
| --- | --- |
| `AGENTS.md` | Your agent knows the rules, the folders and the next step before it writes the first line |
| Easy Fields | Your agent builds real blocks in PHP, and you edit every text and picture yourself without code |
| Easy SVG Pro | You choose icons in a picker, and your agent adds new ones as simple SVG files. The theme also runs without it |

You also get finished blocks, a full example website, a light and a dark mode and a professional development setup. Made by [UnleashWP](https://www.unleash-wp.com).

![The start page of Shaderbit: a curved wooden stair, a large headline and two buttons](screenshot.png)

## Who may use it

| What you build | Free | Needs Enterprise License |
| --- | :---: | :---: |
| Your own private website | ✅ | ❌ |
| The website or shop of your own company | ✅ | ❌ |
| A free project for the community that stays free | ✅ | ❌ |
| Websites for clients | ❌ | ✅ |
| A theme, template or other product you sell | ❌ | ✅ |
| SaaS, website builder or hosting offer | ❌ | ✅ |

For an Enterprise License write to **business@unleash-wp.com**.

## What you get

| | Included |
| --- | :---: |
| Instructions that guide your AI assistant (`AGENTS.md`) | ✅ |
| Block theme with templates, header and footer | ✅ |
| Ready-made blocks and patterns, editable without code | ✅ |
| Light and dark mode | ✅ |
| Example website to start from | ✅ |
| Structured data for search engines | ✅ |
| Development setup with SCSS, checks and ZIP build | ✅ |
| Automatic updates | ❌ |

There are no automatic updates on purpose, because this is your theme now and nothing should overwrite your work. The architecture office you see is only sample content.

## Plugins

| Plugin | Needed | What it does here |
| --- | :---: | --- |
| [Easy Fields](https://www.unleash-wp.com/plugins/easy-fields) | ✅ | Gives every block its fields in the editor. Free |
| [Shaderbit Blocks](shaderbit-dev-blocks) | ✅ | Holds the blocks and projects, so they stay when you change the theme. It is part of this repository |
| [Easy SVG](https://wordpress.org/plugins/easy-svg/) | optional | Safe SVG uploads and your own icon library. Free |
| [Easy SVG Pro](https://www.unleash-wp.com/en/plugins/easy-svg-pro/) | optional | Icon sets and an icon picker in the fields of the blocks. Paid |

You also need a current version of WordPress and PHP. Node.js is only needed when you change the SCSS.

## Start

| Step | What to do |
| --- | --- |
| 1. Install | Upload `shaderbit-dev.zip` under Appearance, Themes and `shaderbit-dev-blocks.zip` under Plugins. Both are in the [releases](https://github.com/unleash-wp/shaderbit-dev/releases) |
| 2. Activate | First Easy Fields, then Shaderbit Blocks, then the theme |
| 3. Fill in | "Company details" in the admin menu: email, phone, address, hours |
| 4. Build | Create a page and choose a pattern under "Shaderbit pages" |

You prefer Git, or want the example website? See [GUIDE.md](GUIDE.md#install-with-git).

## Build it with your AI assistant

Open the folder of the theme in your assistant and tell it what you need. `AGENTS.md` shows it where everything is.

| Step | What to do |
| --- | --- |
| 1. Add the skills | `/plugin install easy-fields --marketplace unleash-wp/easy-fields-skills` in Claude Code, or [another assistant](https://github.com/unleash-wp/easy-fields-skills/blob/main/docs/install.md) |
| 2. Say what you want | "Turn this theme into the website of my company. Ask me for facts you do not have." |
| 3. Check the result | Replace every sample photo, name and address before your website goes live |

A longer example and all steps are in [GUIDE.md](GUIDE.md#make-it-your-own-website).

## Where things are

| Folder | Content |
| --- | --- |
| `theme.json` | Every color, size, font and duration |
| `templates/`, `parts/`, `patterns/` | Page layouts, header and footer |
| `shaderbit-dev-blocks/blocks/` | One folder for each block |
| `src/scss/` | Styles for the blocks of WordPress |
| `demo/`, `tests/` | Example website and checks, only in the repository |

## Commands

| Command | What it does |
| --- | --- |
| `npm install` | Sets up the tools, once |
| `npm run watch` | Builds the CSS while you work |
| `npm run build` | Builds the final files, run it before a commit |
| `npm run lint` | Checks styles and scripts |
| `npm run zip` | Makes both ZIP files from the last commit |

## Learn more

| You want to | Read |
| --- | --- |
| Turn it into your own website | [Make it your own website](GUIDE.md#make-it-your-own-website) |
| Add a block | [Add your own block](GUIDE.md#add-your-own-block) |
| Change colors | [Colors](GUIDE.md#colors) |
| Add icons | [Add an icon](GUIDE.md#add-an-icon) |
| Set up search engines | [Search engines, AI and social networks](GUIDE.md#search-engines-ai-and-social-networks) |
| Solve a problem | [Common mistakes](GUIDE.md#common-mistakes) |
| Learn how Easy Fields works | [Documentation](https://support.unleash-wp.com/en/guides/easy-fields/introduction) |

## License

- Your own website, private or for your own company: free.
- Free projects for the community: free.
- Websites for clients, a paid product or SaaS: Enterprise License, business@unleash-wp.com.

The UnleashWP Starter Theme License in [LICENSE.md](LICENSE.md) has the full text. It also covers the development setup and the instructions for AI assistants, and it says what you may not publish.

The PHP code that runs inside WordPress may also be used on its own under the GNU General Public License, version 2 or later, see [licenses/GPL-2.0.txt](licenses/GPL-2.0.txt). Page layouts, texts, demo content, scripts and tests are not part of that. Fonts and libraries keep their own licenses and are listed in [THIRD-PARTY.md](THIRD-PARTY.md), the photos of the demo in `demo/credits.php`.

UnleashWP® is a registered trademark in Germany.
