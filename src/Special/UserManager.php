<?php

namespace BlueSpice\UserManager\Special;

use MediaWiki\Config\Config;
use MediaWiki\Config\ConfigFactory;
use MediaWiki\Html\Html;
use MediaWiki\Registration\ExtensionRegistry;
use OOJSPlus\Special\OOJSGridSpecialPage;

class UserManager extends OOJSGridSpecialPage {
	/** @var Config */
	private $config;

	/**
	 * @param ConfigFactory $configFactory
	 */
	public function __construct( ConfigFactory $configFactory ) {
		parent::__construct( 'UserManager', 'wikiadmin' );
		$this->config = $configFactory->makeConfig( 'bsg' );
	}

	/**
	 * @param string $subPage
	 * @return void
	 */
	public function doExecute( $subPage ) {
		$this->getOutput()->addModules( 'ext.bluespice.userManager' );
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
}
