$( () => {

	require( './ui/UserManagementPanel.js' );
	require( './ui/GroupDetailsPanel.js' );

	const $userManagerCnt = $( '#bs-usermanager-grid' );
	if ( $userManagerCnt.length ) {
		// Extensions can register row actions in these modules, so they must be loaded first
		const actionModules = mw.config.get( 'bsUserManagerActionModules' ) || [];
		mw.loader.using( actionModules ).always( () => {
			const panel = new bs.usermanager.ui.UserManagementPanel();
			$userManagerCnt.append( panel.$element );
		} );
	}

	const $detailsCnt = $( '#bs-usermanager-group-details' );
	if ( $detailsCnt.length ) {
		$detailsCnt.append( new bs.usermanager.ui.GroupDetailsPanel( {
			groupName: $detailsCnt.data( 'group' )
		} ).$element );
	}
} );
