$( () => {
	// Extensions can register row actions in these modules, so they must be loaded first
	const actionModules = mw.config.get( 'bsUserManagerActionModules' ) || [];
	mw.loader.using( actionModules ).always( () => {
		const panel = new bs.usermanager.ui.UserManagerPanel( {
			permissions: mw.config.get( 'bsUserManagerPermissions' )
		} );
		$( '#bs-usermanager-grid' ).append( panel.$element );
	} );
} );
