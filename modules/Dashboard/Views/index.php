<div class="container-fluid" id="page-content">
    <?php
    //Getting all user roles
    use Libs\Auth;
    use Libs\Perm_Auth;

    $perm = Perm_Auth::getPermissions();
    //verifying user roles
    if ($perm->verifyPermission('dashboard_admin')) {
	    include 'dashboard.php';
    } elseif ($perm->verifyPermission('user_dashboard')) {
	    include 'user_dashboard.php';
    }
    ?>
</div>
