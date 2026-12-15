const assert = require( 'node:assert/strict' );
const fs = require( 'node:fs' );
const path = require( 'node:path' );
const { fr, en } = require( '../assets/js/translations.json' );

for ( const [ source, target ] of [ [ fr, en ], [ fr.assistant, en.assistant ] ] ) {
	assert.deepEqual( Object.keys( source ).sort(), Object.keys( target ).sort() );
}
const root = path.resolve( __dirname, '..' );
for ( const dir of [ root, path.join( root, 'template-parts' ) ] ) {
	for ( const file of fs.readdirSync( dir ).filter( ( name ) => name.endsWith( '.php' ) ) ) {
		const markup = fs.readFileSync( path.join( dir, file ), 'utf8' );
		for ( const [ , key ] of markup.matchAll( /data-(?:lang|label)="([^"]+)"/g ) ) {
			for ( const labels of [ fr, en ] ) {
				assert.ok( ( labels[ key ] ?? labels.assistant[ key ] )?.trim(), file + ' — ' + key );
			}
		}
	}
}
