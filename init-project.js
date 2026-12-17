/**
 * Turns a fresh copy of Akmon into a new theme of your own.
 *
 *   npm run init-project
 *   npm run init-project -- --name "My Theme" --slug my-theme --author "Me" --author-uri https://example.com
 *
 * It asks for whatever the flags leave out, renames everything that carries
 * Akmon's name, slug or author, writes a README for the new theme, and then
 * deletes itself. Run it once, before the first `npm run server:start`.
 *
 * It only uses Node's own modules, so it runs before `npm install` too.
 */

'use strict';

const fs = require( 'fs' );
const path = require( 'path' );
const readline = require( 'readline' );
const { parseArgs } = require( 'util' );

const ROOT = __dirname;
const SELF = path.basename( __filename );

// What a fresh copy of Akmon says. Each answer replaces one of these.
const AKMON = {
	name: 'Akmon',
	slug: 'akmon',
	author: 'Twenty Bellows',
	authorUri: 'https://twentybellows.com',
	repository: 'https://github.com/Twenty-Bellows/akmon-theme',
};

const FRESH_VERSION = '1.0.0';

// Only these are searched for Akmon's name and slug. Fonts, images and the
// screenshot are left alone.
const TEXT_EXTENSIONS = new Set( [ '.php', '.html', '.json', '.css', '.scss', '.js', '.yml', '.yaml', '.md' ] );

// Never searched, wherever they are.
const SKIP_NAMES = new Set( [ '.git', 'node_modules' ] );

// Never searched: build output, what gets deleted, and the files rewritten as a
// whole below.
const SKIP_PATHS = new Set( [
	'release',
	path.join( '.github', 'images' ),
	path.join( '.github', 'template' ),
	SELF,
	'README.md',
	'style.css',
	'package.json',
	'package-lock.json',
] );

// Copied into place before anything is deleted: the new theme's screenshot,
// which says where it came from, replaces Akmon's.
const COPY = [ [ path.join( '.github', 'template', 'screenshot.png' ), 'screenshot.png' ] ];

// The pictures in Akmon's README, which nothing else uses, the files copied
// out above, and this script.
const DELETE = [ path.join( '.github', 'images' ), path.join( '.github', 'template' ), SELF ];

// Text between these markers is about Akmon itself, such as how to maintain it
// as a template, and is removed from the new theme along with the markers.
const AKMON_ONLY = /<!-- akmon-only -->[\s\S]*?<!-- \/akmon-only -->(?:\s*\n|\s*$)/g;

const HELP = `Turns this copy of Akmon into a new theme.

  npm run init-project
  npm run init-project -- [options]

Options (anything left out is asked for):
  --name <name>          The theme's name, as WordPress shows it.
  --slug <slug>          The theme's folder, text domain and pattern prefix.
                         Lowercase letters, numbers and hyphens.
  --author <author>      Defaults to ${ AKMON.author }.
  --author-uri <url>     Defaults to ${ AKMON.authorUri }.
  -h, --help             Show this and stop.
`;

/* ------------------------------------------------------------------------ */
/* Checking answers                                                          */
/* ------------------------------------------------------------------------ */

// A name or author lands in the style.css header comment (where WordPress
// strips anything that looks like a tag), in JSON, and (for the name) in a
// double-quoted shell argument in the release workflow.
const UNSAFE_TEXT = /["`$\\<>]|\*\/|[\u0000-\u001f\u007f]/;

function checkText( label ) {
	return ( value ) => {
		if ( ! value ) {
			return `${ label } can't be empty.`;
		}
		if ( UNSAFE_TEXT.test( value ) ) {
			return `${ label } can't contain " \` $ \\ < > or */, because it's written into style.css, package.json and the release workflow.`;
		}
		return null;
	};
}

function checkSlug( value ) {
	if ( ! /^[a-z0-9]+(?:-[a-z0-9]+)*$/.test( value ) ) {
		return 'The slug can only have lowercase letters and numbers, with single hyphens between words, like my-theme.';
	}
	if ( value === AKMON.slug ) {
		return `"${ AKMON.slug }" is Akmon's own slug. Your theme needs one of its own.`;
	}
	return null;
}

function checkUri( value ) {
	const problem = 'The author URI has to be a full web address, like https://example.com.';
	let url;
	try {
		url = new URL( value );
	} catch {
		return problem;
	}
	if ( ! [ 'http:', 'https:' ].includes( url.protocol ) || /[\s"'<>`$\\]|\*\//.test( value ) ) {
		return problem;
	}
	return null;
}

function slugify( name ) {
	return name
		.normalize( 'NFKD' )
		.replace( /[̀-ͯ]/g, '' )
		.toLowerCase()
		.replace( /[^a-z0-9]+/g, '-' )
		.replace( /^-|-$/g, '' );
}

const QUESTIONS = [
	{ key: 'name', flag: 'name', prompt: 'Theme name', check: checkText( 'The theme name' ) },
	{ key: 'slug', flag: 'slug', prompt: 'Theme slug', check: checkSlug, fallback: ( answers ) => slugify( answers.name ) },
	{ key: 'author', flag: 'author', prompt: 'Author', check: checkText( 'The author' ), fallback: () => AKMON.author },
	{ key: 'authorUri', flag: 'author-uri', prompt: 'Author URI', check: checkUri, fallback: () => AKMON.authorUri },
];

/* ------------------------------------------------------------------------ */
/* Small helpers                                                             */
/* ------------------------------------------------------------------------ */

function fail( message ) {
	console.error( `\n${ message }` );
	process.exit( 1 );
}

function read( relative ) {
	return fs.readFileSync( path.join( ROOT, relative ), 'utf8' );
}

function exists( relative ) {
	return fs.existsSync( path.join( ROOT, relative ) );
}

function escapeHtml( value ) {
	return value.replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' ).replace( /"/g, '&quot;' );
}

function escapeMarkdown( value ) {
	return value.replace( /[[\]*_<>]/g, ( character ) => `\\${ character }` );
}

// The value of a header field in style.css, such as "Theme Name".
function headerField( css, field ) {
	const match = css.match( new RegExp( `^[ \\t*]*${ field }:[ \\t]*([^\\r\\n]*)`, 'm' ) );
	return match ? match[ 1 ].trim() : null;
}

function setHeaderField( css, field, value ) {
	return css.replace( new RegExp( `^([ \\t*]*${ field }:[ \\t]*)[^\\r\\n]*`, 'm' ), ( _, lead ) => lead + value );
}

// JSON written back with the indent it was read with, so the diff is only
// what changed.
function stringify( data, source ) {
	const indent = /^\{\r?\n(\t| +)/.exec( source );
	return JSON.stringify( data, null, indent ? indent[ 1 ] : '\t' ) + '\n';
}

// Every text file worth searching, as paths relative to the theme.
function textFiles( directory = '' ) {
	const found = [];
	for ( const entry of fs.readdirSync( path.join( ROOT, directory ), { withFileTypes: true } ) ) {
		const relative = path.join( directory, entry.name );
		if ( SKIP_NAMES.has( entry.name ) || SKIP_PATHS.has( relative ) ) {
			continue;
		}
		if ( entry.isDirectory() ) {
			found.push( ...textFiles( relative ) );
		} else if ( entry.isFile() && TEXT_EXTENSIONS.has( path.extname( entry.name ) ) ) {
			found.push( relative );
		}
	}
	return found;
}

/* ------------------------------------------------------------------------ */
/* Asking                                                                    */
/* ------------------------------------------------------------------------ */

// Asks one line at a time. It reads through the interface's async iterator,
// which keeps lines that arrive before they're asked for, so answers piped in
// all at once are read in order. (readline/promises' question() drops them.)
function prompter() {
	const lines = readline.createInterface( { input: process.stdin, output: process.stdout } );
	const next = lines[ Symbol.asyncIterator ]();

	lines.on( 'SIGINT', () => {
		console.log( '\nNothing was changed.' );
		process.exit( 130 );
	} );

	return {
		async ask( text ) {
			lines.setPrompt( text );
			lines.prompt();
			const { value, done } = await next.next();
			if ( done ) {
				fail( 'The input ended before every question was answered. Nothing was changed.' );
			}
			if ( ! process.stdin.isTTY ) {
				process.stdout.write( `${ value }\n` );
			}
			return value.trim();
		},
		close: () => lines.close(),
	};
}

async function gather( flags ) {
	const answers = {};

	// Every flag is checked before anything is asked.
	for ( const question of QUESTIONS ) {
		if ( flags[ question.flag ] !== undefined ) {
			const problem = question.check( flags[ question.flag ].trim() );
			if ( problem ) {
				fail( `--${ question.flag }: ${ problem }` );
			}
		}
	}

	let asker = null;

	try {
		for ( const question of QUESTIONS ) {
			if ( flags[ question.flag ] !== undefined ) {
				answers[ question.key ] = flags[ question.flag ].trim();
				continue;
			}

			asker ??= prompter();
			const fallback = question.fallback ? question.fallback( answers ) : '';

			for ( ;; ) {
				const value = ( await asker.ask( fallback ? `${ question.prompt } [${ fallback }]: ` : `${ question.prompt }: ` ) ) || fallback;
				const problem = question.check( value );
				if ( ! problem ) {
					answers[ question.key ] = value;
					break;
				}
				if ( ! process.stdin.isTTY ) {
					fail( `${ question.prompt }: ${ problem }` );
				}
				console.log( `  ${ problem }` );
			}
		}

		// Only ask to go ahead when someone is there to answer. With every
		// answer given as a flag, the flags are the go-ahead.
		if ( asker && process.stdin.isTTY ) {
			console.log( `\nThis copy of ${ AKMON.name } becomes:` );
			console.log( `  Name:        ${ answers.name }` );
			console.log( `  Slug:        ${ answers.slug }` );
			console.log( `  Author:      ${ answers.author }` );
			console.log( `  Author URI:  ${ answers.authorUri }` );
			console.log( '' );
			const go = ( await asker.ask( 'Go ahead? [Y/n] ' ) ).toLowerCase();
			if ( go && ! [ 'y', 'yes' ].includes( go ) ) {
				console.log( 'Nothing was changed.' );
				process.exit( 0 );
			}
		}
	} finally {
		asker?.close();
	}

	return answers;
}

/* ------------------------------------------------------------------------ */
/* Working out every change before making any                                */
/* ------------------------------------------------------------------------ */

function plan( answers ) {
	const { name, slug, author, authorUri } = answers;
	const writes = new Map();

	// Pattern Builder files patterns under categories named after the theme,
	// like akmon_elements. It only keeps adding to inc/pattern-categories.php
	// while that file is exactly what it would generate, which holds as long as
	// every name and the text domain change together, as they do here.
	const categoryPrefix = slug.replace( /-/g, '_' );

	// Akmon's name and slug change everywhere. Its author only changes where
	// the theme credits its author (the markup and the package description), so
	// a mention of Twenty Bellows' plugins elsewhere stays as it is.
	const swap = ( text, { credit = false } = {} ) => {
		let swapped = text
			.replace( AKMON_ONLY, '' )
			.replace( /\bakmon_/g, () => `${ categoryPrefix }_` )
			.replace( /\bakmon\b/g, () => slug )
			.replace( /\bAkmon\b/g, () => name );
		if ( credit === 'html' ) {
			swapped = swapped
				.replace( /href="https:\/\/twentybellows\.com\/?"/g, () => `href="${ escapeHtml( authorUri ) }"` )
				.replace( /\bTwenty Bellows\b/g, () => escapeHtml( author ) );
		} else if ( credit === 'text' ) {
			swapped = swapped.replace( /\bTwenty Bellows\b/g, () => author );
		}
		return swapped;
	};

	for ( const file of textFiles() ) {
		const before = read( file );
		const after = swap( before, { credit: [ '.php', '.html' ].includes( path.extname( file ) ) && 'html' } );
		if ( after !== before ) {
			writes.set( file, after );
		}
	}

	// style.css: renamed like the rest, then the header fields are set
	// outright, whatever Akmon's say.
	let css = swap( read( 'style.css' ) );
	for ( const [ field, value ] of [
		[ 'Theme Name', name ],
		[ 'Author', author ],
		[ 'Author URI', authorUri ],
		[ 'Version', FRESH_VERSION ],
		[ 'Text Domain', slug ],
	] ) {
		css = setHeaderField( css, field, value );
	}
	writes.set( 'style.css', css );

	// package.json and package-lock.json are edited as data.
	const packageSource = read( 'package.json' );
	const pkg = JSON.parse( packageSource );
	pkg.name = slug;
	pkg.version = FRESH_VERSION;
	pkg.author = author;
	if ( typeof pkg.description === 'string' ) {
		pkg.description = swap( pkg.description, { credit: 'text' } );
	}
	if ( pkg.scripts ) {
		delete pkg.scripts[ 'init-project' ];
		for ( const script of Object.keys( pkg.scripts ) ) {
			pkg.scripts[ script ] = swap( pkg.scripts[ script ] );
		}
	}
	writes.set( 'package.json', stringify( pkg, packageSource ) );

	if ( exists( 'package-lock.json' ) ) {
		const lockSource = read( 'package-lock.json' );
		const lock = JSON.parse( lockSource );
		lock.name = slug;
		lock.version = FRESH_VERSION;
		if ( lock.packages?.[ '' ] ) {
			lock.packages[ '' ].name = slug;
			lock.packages[ '' ].version = FRESH_VERSION;
		}
		writes.set( 'package-lock.json', stringify( lock, lockSource ) );
	}

	// The script is gone after this, so the line keeping it out of the zip goes too.
	if ( exists( '.distignore' ) ) {
		const distignore = read( '.distignore' );
		const trimmed = distignore.replace( new RegExp( `^/${ SELF.replace( '.', '\\.' ) }\\r?\\n`, 'm' ), '' );
		if ( trimmed !== distignore ) {
			writes.set( '.distignore', trimmed );
		}
	}

	writes.set( 'README.md', readme( answers ) );

	return {
		writes,
		copies: COPY.filter( ( [ from ] ) => exists( from ) ),
		deletes: DELETE.filter( exists ),
	};
}

function readme( { name, slug, author, authorUri } ) {
	const wpEnv = exists( '.wp-env.json' ) ? JSON.parse( read( '.wp-env.json' ) ) : {};
	const port = wpEnv.port || 8888;
	const requires = headerField( read( 'style.css' ), 'Requires at least' );
	const title = escapeMarkdown( name );

	return `# ${ title }

${ title } is a WordPress block theme by [${ escapeMarkdown( author ) }](${ authorUri }). It started as a copy of [${ AKMON.name }](${ AKMON.repository }), the starter theme from Twenty Bellows, so its sections, pages and styles are ${ AKMON.name }'s until you change them.

## What a site needs

${ title } needs WordPress ${ requires || '7.1' } or later.

To use the synced patterns that come with it, install [Synced Patterns for Themes](https://wordpress.org/plugins/synced-patterns-for-themes/) and keep it active. Without it, every feature card, price tier and team member shows the same placeholder text.

[Pattern Builder](https://wordpress.org/plugins/pattern-builder/) is for developing the theme, so keep it on your development site and off the live one. It does the same job as Synced Patterns for Themes, which stays idle while Pattern Builder is active.

## Working on the theme

You'll need Node 22.13 or later and Docker.

\`\`\`bash
npm install
npm run server:start
\`\`\`

That runs WordPress at http://localhost:${ port } with ${ title } active, along with Pattern Builder, Synced Patterns for Themes, and MCP Adapter, which lets an agent use Pattern Builder's tools. WordPress sees the theme as \`${ slug }\`, and every pattern name starts with \`${ slug }/\`.

- \`npm run build\` compiles \`src/\` and \`scss/\` into \`build/\`, which we commit. \`npm run watch\` does the same as you edit.
- \`npm run package\` writes an installable \`release/${ slug }.zip\`.
- \`npm run server:stop\` stops WordPress when you're done.

Edit patterns with Pattern Builder where you can, so the markup stays valid in the editor. To see the theme the way a live site does, turn Pattern Builder off with \`npm run wp-env run cli wp plugin deactivate pattern-builder\`, and back on with \`activate\`.

\`AGENTS.md\` tells an agent what it needs to know to work on the theme, and \`CLAUDE.md\` points Claude Code to it. With the site running, \`.mcp.json\` gives an agent Pattern Builder's tools.

For photos, the \`pexels\` skill in \`.claude/skills/pexels/\` lets an agent find free photos on [Pexels](https://www.pexels.com) and save them into \`assets/images/\`, sized for where they go and with their credits recorded. It needs a [Pexels API key](https://www.pexels.com/api/), which is free. Copy \`.env.example\` to \`.env\` and put your key after \`PEXELS_API_KEY=\`. Git ignores \`.env\`, and the release zip leaves it out.

\`screenshot.png\` says the theme was crafted from ${ AKMON.name }. Once the theme has a look of its own, replace it with a 1200 × 900 picture of it: that's what WordPress shows under Appearance > Themes.

## Releasing a new version

Set the new version in \`style.css\`, \`package.json\` and \`package-lock.json\`, and merge that into \`main\`. Then tag it:

\`\`\`bash
git switch main && git pull
git tag v1.0.1
git push origin v1.0.1
\`\`\`

GitHub builds the theme and publishes a release with \`${ slug }.zip\` attached. The build stops if the tag doesn't match the version in \`style.css\` and \`package.json\`.
`;
}

/* ------------------------------------------------------------------------ */
/* Doing it                                                                  */
/* ------------------------------------------------------------------------ */

function apply( { writes, copies, deletes } ) {
	console.log( '' );
	for ( const [ file, contents ] of writes ) {
		fs.writeFileSync( path.join( ROOT, file ), contents, 'utf8' );
		console.log( `  Updated  ${ file }` );
	}
	for ( const [ from, to ] of copies ) {
		fs.copyFileSync( path.join( ROOT, from ), path.join( ROOT, to ) );
		console.log( `  Replaced ${ to }` );
	}
	for ( const target of deletes ) {
		fs.rmSync( path.join( ROOT, target ), { recursive: true, force: true } );
		console.log( `  Deleted  ${ target }` );
	}
}

// Anything that still says Akmon after the rename, other than the README's
// credit. A new kind of reference in Akmon shows up here before it ships in
// someone's theme.
function leftovers() {
	const found = [];
	for ( const file of [ ...textFiles(), 'style.css', 'package.json', 'package-lock.json', '.distignore' ] ) {
		if ( ! exists( file ) ) {
			continue;
		}
		read( file ).split( /\r?\n/ ).forEach( ( line, index ) => {
			if ( /akmon/i.test( line ) ) {
				found.push( `  ${ file }:${ index + 1 }  ${ line.trim() }` );
			}
		} );
	}
	return found;
}

function stillAkmonsRepository() {
	const config = path.join( ROOT, '.git', 'config' );
	return fs.existsSync( config ) && fs.statSync( config ).isFile() && /akmon-theme/.test( fs.readFileSync( config, 'utf8' ) );
}

async function main() {
	let flags;
	try {
		( { values: flags } = parseArgs( {
			options: {
				name: { type: 'string' },
				slug: { type: 'string' },
				author: { type: 'string' },
				'author-uri': { type: 'string' },
				help: { type: 'boolean', short: 'h' },
			},
		} ) );
	} catch ( error ) {
		fail( `${ error.message }\n\n${ HELP }` );
	}

	if ( flags.help ) {
		console.log( HELP );
		return;
	}

	const themeName = exists( 'style.css' ) ? headerField( read( 'style.css' ), 'Theme Name' ) : null;
	if ( themeName !== AKMON.name ) {
		fail( `style.css names this theme ${ themeName ? `"${ themeName }"` : 'nothing' }, not ${ AKMON.name }. This script only runs on a fresh copy of ${ AKMON.name }.` );
	}

	console.log( `Make a new theme from ${ AKMON.name }` );

	const answers = await gather( flags );
	const changes = plan( answers );
	apply( changes );

	const left = leftovers();
	if ( left.length ) {
		console.log( `\nThese still mention ${ AKMON.name }. Check whether they should:` );
		console.log( left.join( '\n' ) );
	}

	const port = exists( '.wp-env.json' ) ? JSON.parse( read( '.wp-env.json' ) ).port || 8888 : 8888;

	console.log( `\nDone. This is ${ answers.name } now.` );
	console.log( '\nTo see it running:' );
	console.log( '  npm install' );
	console.log( '  npm run server:start' );
	console.log( `  and open http://localhost:${ port }` );

	if ( stillAkmonsRepository() ) {
		console.log( `\nThis folder still has ${ AKMON.name }'s git history and points at its repository on GitHub.` );
		console.log( 'To start your own history: rm -rf .git && git init' );
	}
}

main().catch( ( error ) => fail( error.stack || String( error ) ) );
