#!/usr/bin/env node
/**
 * Search Pexels for photos and save them into the theme.
 * No dependencies. Needs Node 20.12+ and PEXELS_API_KEY in the environment or the theme's .env.
 */
import { existsSync, mkdirSync, mkdtempSync, readFileSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join, relative, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { parseArgs } from 'node:util';

const ROOT = resolve( dirname( fileURLToPath( import.meta.url ) ), '../../../..' );
const IMAGES = join( ROOT, 'assets/images' );
const CREDITS = join( IMAGES, 'credits.json' );
const API = 'https://api.pexels.com/v1';

const USAGE = `Usage: node .claude/skills/pexels/scripts/pexels.mjs <command>

  search <query>    [--orientation landscape|portrait|square] [--size large|medium|small]
                    [--color <name|#hex>] [--locale en-US] [--page 1] [--per-page 15]
  curated           [--page 1] [--per-page 15]
  get <id>
  preview <id...>   [--out <dir>]
  download <id>     --name <kebab-case-name> [--width 1600] [--height <px>]
                    [--format webp|jpg] [--force]

--height crops to exactly width x height. Without it the photo keeps its own shape.`;

const OPTIONS = {
	search: [ 'orientation', 'size', 'color', 'locale', 'page', 'per-page' ],
	curated: [ 'page', 'per-page' ],
	get: [],
	preview: [ 'out' ],
	download: [ 'name', 'width', 'height', 'format', 'force' ],
};

class UserError extends Error {}

function integer( value, label, max = Infinity ) {
	const number = Number( value );
	if ( ! Number.isInteger( number ) || number < 1 || number > max ) {
		throw new UserError( `${ label } must be a whole number from 1${ max === Infinity ? '' : ` to ${ max }` }.` );
	}
	return number;
}

function oneOf( value, allowed, label ) {
	if ( value !== undefined && ! allowed.includes( value ) ) {
		throw new UserError( `${ label } must be one of: ${ allowed.join( ', ' ) }.` );
	}
	return value;
}

function apiKey() {
	const env = join( ROOT, '.env' );
	if ( ! process.env.PEXELS_API_KEY && existsSync( env ) ) {
		process.loadEnvFile( env );
	}
	if ( ! process.env.PEXELS_API_KEY ) {
		throw new UserError( `PEXELS_API_KEY is not set. Add it to ${ env }.` );
	}
	return process.env.PEXELS_API_KEY;
}

async function api( path, params = {} ) {
	const url = new URL( API + path );
	for ( const [ key, value ] of Object.entries( params ) ) {
		if ( value !== undefined ) {
			url.searchParams.set( key, value );
		}
	}
	const response = await fetch( url, { headers: { Authorization: apiKey() } } );
	if ( ! response.ok ) {
		const hint = {
			401: 'Pexels refused the API key. Check PEXELS_API_KEY.',
			403: 'Pexels refused the request. Check PEXELS_API_KEY.',
			404: 'Pexels has nothing at that address. Check the photo ID.',
			429: 'Pexels rate limit reached. Stop and try again later.',
		}[ response.status ];
		throw new UserError( `Pexels answered ${ response.status }. ${ hint ?? '' }`.trim() );
	}
	return response.json();
}

async function image( photo, params ) {
	const url = new URL( photo.src.original );
	url.search = new URLSearchParams( { auto: 'compress', cs: 'tinysrgb', ...params } );
	const response = await fetch( url );
	const type = response.headers.get( 'content-type' ) ?? '';
	if ( ! response.ok || ! type.startsWith( 'image/' ) ) {
		throw new UserError( `Could not fetch photo ${ photo.id }: ${ response.status } ${ type }` );
	}
	return { type, bytes: Buffer.from( await response.arrayBuffer() ) };
}

const getPhoto = ( id ) => api( `/photos/${ integer( id, 'The photo ID' ) }` );

const summary = ( photo ) => ( {
	id: photo.id,
	width: photo.width,
	height: photo.height,
	alt: photo.alt,
	color: photo.avg_color,
	photographer: photo.photographer,
	url: photo.url,
} );

const print = ( value ) => console.log( JSON.stringify( value, null, 2 ) );

function printList( result ) {
	print( {
		total: result.total_results,
		page: result.page,
		more: Boolean( result.next_page ),
		photos: result.photos.map( summary ),
	} );
}

const paging = ( options ) => ( {
	page: integer( options.page ?? 1, '--page' ),
	per_page: integer( options[ 'per-page' ] ?? 15, '--per-page', 80 ),
} );

const commands = {
	async search( args, options ) {
		const query = args.join( ' ' ).trim();
		if ( ! query ) {
			throw new UserError( 'search needs a query.' );
		}
		printList(
			await api( '/search', {
				query,
				orientation: oneOf( options.orientation, [ 'landscape', 'portrait', 'square' ], '--orientation' ),
				size: oneOf( options.size, [ 'large', 'medium', 'small' ], '--size' ),
				color: options.color,
				locale: options.locale,
				...paging( options ),
			} )
		);
	},

	async curated( args, options ) {
		printList( await api( '/curated', paging( options ) ) );
	},

	async get( [ id ] ) {
		print( await getPhoto( id ) );
	},

	async preview( ids, options ) {
		if ( ! ids.length ) {
			throw new UserError( 'preview needs at least one photo ID.' );
		}
		const out = options.out ? resolve( options.out ) : mkdtempSync( join( tmpdir(), 'pexels-' ) );
		mkdirSync( out, { recursive: true } );
		for ( const id of ids ) {
			const photo = await getPhoto( id );
			const { bytes } = await image( photo, { w: 600, fm: 'jpg' } );
			const file = join( out, `${ photo.id }.jpg` );
			writeFileSync( file, bytes );
			console.log( file );
		}
	},

	async download( [ id ], options ) {
		const format = oneOf( options.format ?? 'webp', [ 'webp', 'jpg' ], '--format' );
		if ( ! /^[a-z0-9]+(-[a-z0-9]+)*$/.test( options.name ?? '' ) ) {
			throw new UserError( 'download needs --name in kebab-case, without an extension.' );
		}
		let width = integer( options.width ?? 1600, '--width' );
		let height = options.height && integer( options.height, '--height' );
		const filename = `${ options.name }.${ format }`;
		const file = join( IMAGES, filename );
		if ( existsSync( file ) && ! options.force ) {
			throw new UserError( `${ relative( ROOT, file ) } already exists. Choose another name, or pass --force to replace it.` );
		}
		// Read before downloading, so a broken file stops us before anything is written.
		const credits = existsSync( CREDITS ) ? JSON.parse( readFileSync( CREDITS, 'utf8' ) ) : {};

		const photo = await getPhoto( id );
		// Never ask for more pixels than the photo has. A crop keeps its shape.
		const scale = Math.min( 1, photo.width / width, height ? photo.height / height : 1 );
		width = Math.round( width * scale );
		height = height && Math.round( height * scale );

		const { type, bytes } = await image( photo, {
			w: width,
			...( height && { h: height, fit: 'crop' } ),
			fm: format,
		} );
		const expected = format === 'webp' ? 'image/webp' : 'image/jpeg';
		if ( type.split( ';' )[ 0 ] !== expected ) {
			throw new UserError( `Expected ${ expected } but Pexels sent ${ type }. Nothing was saved.` );
		}

		mkdirSync( IMAGES, { recursive: true } );
		writeFileSync( file, bytes );
		credits[ filename ] = {
			source: 'Pexels',
			id: photo.id,
			url: photo.url,
			photographer: photo.photographer,
			photographer_url: photo.photographer_url,
		};
		const sorted = Object.fromEntries( Object.entries( credits ).sort( ( [ a ], [ b ] ) => ( a < b ? -1 : 1 ) ) );
		writeFileSync( CREDITS, JSON.stringify( sorted, null, '\t' ) + '\n' );

		print( {
			file: relative( ROOT, file ),
			width,
			height: height ?? Math.round( ( width * photo.height ) / photo.width ),
			kilobytes: Math.round( bytes.length / 1024 ),
			pexels_alt: photo.alt,
			credit: credits[ filename ],
		} );
	},
};

try {
	const [ command, ...rest ] = process.argv.slice( 2 );
	if ( ! command || command === 'help' || command === '--help' ) {
		console.log( USAGE );
	} else if ( ! Object.hasOwn( commands, command ) ) {
		throw new UserError( `Unknown command "${ command }".\n\n${ USAGE }` );
	} else {
		const { values, positionals } = parseArgs( {
			args: rest,
			allowPositionals: true,
			options: Object.fromEntries(
				OPTIONS[ command ].map( ( name ) => [ name, { type: name === 'force' ? 'boolean' : 'string' } ] )
			),
		} );
		await commands[ command ]( positionals, values );
	}
} catch ( error ) {
	console.error( error.message );
	process.exitCode = 1;
}
