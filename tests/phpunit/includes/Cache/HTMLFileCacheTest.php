<?php

use MediaWiki\Cache\HTMLFileCache;
use MediaWiki\Context\RequestContext;
use MediaWiki\MainConfigNames;
use MediaWiki\Request\FauxRequest;

/**
 * @covers \MediaWiki\Cache\HTMLFileCache
 * @group Cache
 * @group Database
 */
class HTMLFileCacheTest extends MediaWikiLangTestCase {

	protected function setUp(): void {
		parent::setUp();
		$this->setContentLang( 'sr' );
		$this->overrideConfigValues( [
			MainConfigNames::UseFileCache => true,
			MainConfigNames::DefaultLanguageVariant => 'sr-ec',
		] );
		$this->resetServices();
	}

	private function newContext( string $userLanguage, array $query = [] ): RequestContext {
		$services = $this->getServiceContainer();
		$context = new RequestContext();
		$context->setRequest( new FauxRequest( $query ) );
		$context->setUser( $services->getUserFactory()->newAnonymous( '127.0.0.1' ) );
		$context->setLanguage( $services->getLanguageFactory()->getLanguage( $userLanguage ) );
		return $context;
	}

	/** @dataProvider provideUseFileCache */
	public function testUseFileCache( string $userLanguage, array $query, bool $expected ) {
		$this->assertSame(
			$expected,
			HTMLFileCache::useFileCache( $this->newContext( $userLanguage, $query ) )
		);
	}

	public static function provideUseFileCache() {
		return [
			'content language' => [ 'sr', [], true ],
			// Anonymous users get the default variant as their interface language
			'default variant' => [ 'sr-ec', [], true ],
			'other variant of the content language' => [ 'sr-el', [], false ],
			'other language' => [ 'en', [], false ],
			'uselang would vary the cached output' => [ 'sr', [ 'uselang' => 'sr' ], false ],
			'variant would vary the cached output' => [ 'sr-ec', [ 'variant' => 'sr-el' ], false ],
			'title and action are allowed' => [ 'sr-ec', [ 'title' => 'Foo', 'action' => 'view' ], true ],
		];
	}

	public function testUseFileCacheRejectsRegisteredUser() {
		$context = $this->newContext( 'sr-ec' );
		$context->setUser( $this->getTestUser()->getUser() );
		$this->assertFalse( HTMLFileCache::useFileCache( $context ) );
	}
}
