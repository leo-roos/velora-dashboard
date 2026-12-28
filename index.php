<?php
require __DIR__ . "/config.php";
require __DIR__ . "/functions.php";

session_start();

if (!isset($_SESSION['discord_data'])) {
	header("Location: " . BASE_URL . "/login");
}

include __DIR__ . "/includes/layouts/head.php";
include __DIR__ . "/config.nav.php";

$currentPage = $_GET['page'] ?? '/';
$page = NAVIGATION["/"];

if (isset(NAVIGATION[$currentPage])) {
	$page = NAVIGATION[$currentPage];
}
require_once "functions.js.php";
?>

<div id="container">
    <?php include_once __DIR__ . "/includes/components/modal.php"; ?>

	<?php include_once __DIR__ . '/includes/layouts/sidebar.php'; ?>
	<main class="dashboard">
		<?php
			include_once __DIR__ . '/includes/components/header.php';
			echo '<div class="content ' . ($page['url'] == "/" ? "main" : $page['url']) . '">';
			include_once __DIR__ . '/includes/views/dashboard/' . $page['page'];
			echo '</div>';
		?>
	</main>
	
	<?php include_once __DIR__ . '/includes/components/notifications.php'; ?>
</div>

<script src="<?php echo BASE_URL . '/assets/script/main.js?v=' . filemtime($_SERVER['DOCUMENT_ROOT'] . parse_url(BASE_URL, PHP_URL_PATH) . '/assets/script/main.js'); ?>"></script>

<?php include_once __DIR__ . "/includes/forms/index.php"; ?>
<?php include_once __DIR__ . "/includes/layouts/footer.php"; ?>