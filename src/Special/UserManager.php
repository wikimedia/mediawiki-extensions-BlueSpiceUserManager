<?php

namespace BlueSpice\UserManager\Special;

use BlueSpice\UserManager\GroupManager;
use MediaWiki\Config\Config;
use MediaWiki\Config\ConfigFactory;
use MediaWiki\Context\RequestContext;
use MediaWiki\Html\Html;
use MediaWiki\Registration\ExtensionRegistry;
use OOJSPlus\Special\OOJSGridSpecialPage;
use OOUI\MessageWidget;

class UserManager extends OOJSGridSpecialPage {

	/** @var Config */
	private $config;

	/**
	 * @param ConfigFactory $configFactory
	 * @param GroupManager $groupManager
	 */
	public function __construct(
		ConfigFactory $configFactory,
		private readonly GroupManager $groupManager
	) {
		parent::__construct( 'UserManager' );
		$this->config = $configFactory->makeConfig( 'bsg' );
	}

	/** @inheritDoc */
	public function getRestriction(): string {
		return 'wikiadmin';
	}

	/**
	 * @param string $subPage
	 * @return void
	 */
	public function execute( $subPage ) {
		$this->getOutput()->addModules( [ 'ext.bluespice.userManager' ] );
		$request = RequestContext::getMain()->getRequest();
		if ( $request->getVal( 'group' ) ) {
			$groupName = $request->getVal( 'group' );
			$this->outputTeam( $groupName );
			parent::execute( $groupName );
			$displayName = $this->groupManager->getGroupDisplayName( $groupName );
			$this->getOutput()->setPageTitle( $displayName );
			return;
		}

		parent::execute( $subPage );
		$this->getOutput()->addHTML(
			Html::element( 'div', [ 'id' => 'bs-usermanager-grid' ] )
		);
		$this->getOutput()->addJsConfigVars( [
			'bsUserManagerForceResetLink' => $this->config->get( 'UserManagerForceResetLink' ),
			'bsUserManagerPermissions' => [
				'editpassword' => $this->getUser()->isAllowedAll( 'userrights', 'usermanager-editpassword' ),
				'usergroups' => $this->getUser()->isAllowedAll( 'userrights', 'wikiadmin' ),
			],
			'bsUserManagerActionModules' => $this->getActionModules()
		] );
	}

	/**
	 * Modules registered by other extensions via the `UserActionModules`
	 * attribute of `BlueSpiceUserManager`. Each entry is a module name, or
	 * an object with `module` and an optional `permission` the user must have.
	 *
	 * @return string[]
	 */
	private function getActionModules(): array {
		$attribute = ExtensionRegistry::getInstance()->getAttribute( 'BlueSpiceUserManagerUserActionModules' );
		$modules = [];
		foreach ( $attribute as $entry ) {
			if ( is_string( $entry ) ) {
				$entry = [ 'module' => $entry ];
			}
			$permission = $entry['permission'] ?? null;
			if ( $permission && !$this->getAuthority()->isAllowed( $permission ) ) {
				continue;
			}
			$modules[] = $entry['module'];
		}
		return $modules;
	}

	/**
	 * @param string $groupName
	 * @return void
	 */
	protected function outputTeam( string $groupName ) {
		try {
			$group = $this->groupManager->assertGroupExists( $groupName );
		} catch ( \Throwable $ex ) {
			$this->getOutput()->enableOOUI();
			$this->getOutput()->addHTML(
				new MessageWidget(
					[
						'type' => 'error',
						'label' => $this->msg( 'bs-usermanager-group-not-found', $groupName )->text()
					]
				)
			);
			return;
		}

		$this->getOutput()->addHTML(
			Html::element( 'div', [
				'id' => 'bs-usermanager-group-details',
				'data-group' => $groupName
			] )
		);
	}
}
