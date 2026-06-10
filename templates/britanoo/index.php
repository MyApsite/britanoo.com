<?php
/**
 * @package     Joomla.Site
 * @subpackage  Templates.protostar
 *
 * @copyright   Copyright (C) 2005 - 2020 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

/** @var JDocumentHtml $this */

$app  = JFactory::getApplication();
$user = JFactory::getUser();

// Output as HTML5
$this->setHtml5(true);

// Getting params from template
$params = $app->getTemplate(true)->params;

// Detecting Active Variables
$option   = $app->input->getCmd('option', '');
$view     = $app->input->getCmd('view', '');
$layout   = $app->input->getCmd('layout', '');
$task     = $app->input->getCmd('task', '');
$itemid   = $app->input->getCmd('Itemid', '');
$sitename = htmlspecialchars($app->get('sitename'), ENT_QUOTES, 'UTF-8');

if ($task === 'edit' || $layout === 'form')
{
	$fullWidth = 1;
}
else
{
	$fullWidth = 0;
}

// Add JavaScript Frameworks
JHtml::_('bootstrap.framework');

// Add template js
JHtml::_('script', 'template.js', array('version' => 'auto', 'relative' => true));

// Add html5 shiv
JHtml::_('script', 'jui/html5.js', array('version' => 'auto', 'relative' => true, 'conditional' => 'lt IE 9'));

// Add Stylesheets
JHtml::_('stylesheet', 'template.css', array('version' => 'auto', 'relative' => true));

// Use of Google Font
if ($this->params->get('googleFont'))
{
	$font = $this->params->get('googleFontName');

	// Handle fonts with selected weights and styles, e.g. Source+Sans+Condensed:400,400i
	$fontStyle = str_replace('+', ' ', strstr($font, ':', true) ?: $font);

	JHtml::_('stylesheet', 'https://fonts.googleapis.com/css?family=' . $font);
	// $this->addStyleDeclaration("
	// h1, h2, h3, h4, h5, h6, .site-title {
	// 	font-family: '" . $fontStyle . "', sans-serif;
	// }");
}

// Template color
if ($this->params->get('templateColor'))
{
	$this->addStyleDeclaration('
	body.site {
		border-top: 3px solid ' . $this->params->get('templateColor') . ';
		background-color: ' . $this->params->get('templateBackgroundColor') . ';
	}
	a {
		color: ' . $this->params->get('templateColor') . ';
	}
	.nav-list > .active > a,
	.nav-list > .active > a:hover,
	.dropdown-menu li > a:hover,
	.dropdown-menu .active > a,
	.dropdown-menu .active > a:hover,
	.nav-pills > .active > a,
	.nav-pills > .active > a:hover,
	.btn-primary {
		background: ' . $this->params->get('templateColor') . ';
	}');
}

// Check for a custom CSS file
JHtml::_('stylesheet', 'user.css', array('version' => 'auto', 'relative' => true));

// Check for a custom js file
JHtml::_('script', 'user.js', array('version' => 'auto', 'relative' => true));

// Load optional RTL Bootstrap CSS
JHtml::_('bootstrap.loadCss', false, $this->direction);

// Adjusting content width
$position7ModuleCount = $this->countModules('position-7');
$position8ModuleCount = $this->countModules('position-8');

if ($position7ModuleCount && $position8ModuleCount)
{
	$span = 'span6';
}
elseif ($position7ModuleCount && !$position8ModuleCount)
{
	$span = 'span9';
}
elseif (!$position7ModuleCount && $position8ModuleCount)
{
	$span = 'span9';
}
else
{
	$span = 'span12';
}

// Logo file or site title param
if ($this->params->get('logoFile'))
{
	$logo = '<img src="' . htmlspecialchars(JUri::root() . $this->params->get('logoFile'), ENT_QUOTES) . '" alt="' . $sitename . '" />';
}
elseif ($this->params->get('sitetitle'))
{
	$logo = '<span class="site-title" title="' . $sitename . '">' . htmlspecialchars($this->params->get('sitetitle'), ENT_COMPAT, 'UTF-8') . '</span>';
}
else
{
	$logo = '<span class="site-title" title="' . $sitename . '">' . $sitename . '</span>';
}
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<jdoc:include type="head" />
	<link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&display=swap" rel="stylesheet"> 
	<link href="templates/britanoo/css/magnific-popup.css" rel="stylesheet" />
	<link href="templates/britanoo/css/jquery.fancybox.min.css" rel="stylesheet" />
	<link href="templates/britanoo/css/fonts.css" rel="stylesheet" />
	<link href="templates/britanoo/css/main.css" rel="stylesheet" />
</head>
<body class="<?php echo $option
	. ' view-' . $view
	. ($layout ? ' layout-' . $layout : ' no-layout')
	. ($task ? ' task-' . $task : ' no-task')
	. ($itemid ? ' itemid-' . $itemid : '')
	. ($params->get('fluidContainer') ? ' fluid' : '')
	. ($this->direction === 'rtl' ? ' rtl' : '');
?>">
	<!-- Header -->
	<header class="header" role="banner">
		<div class="header-top">
			<div class="header-logo-container container">
				<a class="header-logo " href="<?php echo $this->baseurl; ?>/">
					<!-- <?php echo $logo; ?> -->
					<!-- <?php if ($this->params->get('sitedescription')) : ?>
						<?php echo '<div class="site-description">' . htmlspecialchars($this->params->get('sitedescription'), ENT_COMPAT, 'UTF-8') . '</div>'; ?>
					<?php endif; ?> -->
					<img src="/images/logo.svg" alt="" class="">
				</a>
			</div>
			<nav class="navigation" role="navigation">
				<div class="container">
				<div class="navbar">
					<a class="btn btn-navbar collapsed" data-toggle="collapse" data-target=".nav-collapse">
						<!-- <span class="element-invisible"><?php echo JTEXT::_('TPL_PROTOSTAR_TOGGLE_MENU'); ?></span> -->
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</a>
				</div>
				<div class="nav-collapse">
					<div class="navigation-flex">
						<jdoc:include type="modules" name="position-1" style="none" />
						<div class="nav-contacts">
							<div class="nav-contact__col">
								<a href="tel:+380637854874" class="nav-contact__link">+38 063 78 54 874</a>
								<a href="mailto:mr.britano@gmail.com" class="nav-contact__link">mr.britano@gmail.com</a>
							</div>
							<div class="nav-contact__col">
								<a target="_blank" href="https://www.instagram.com/mr.britano/" class="nav-contact__link nav-contact--inst"><i class="icon icon-instagram" aria-hidden="true"></i> mr.britano</a>
								<a href="#" class="nav-contact__link nav-contact__clb callback">обратный звонок</a>
							</div>
						</div>
					</div>
				</div>
				</div>
			</nav>
		</div>
		<jdoc:include type="modules" name="banner" style="xhtml" />
	</header>
	<!-- Body -->
	<div class="body" id="top">
		<div class="container<?php echo ($params->get('fluidContainer') ? '-fluid' : ''); ?>">
			<jdoc:include type="modules" name="category" style="none" />
			<div class="row-fluid">
				<?php if ($position8ModuleCount) : ?>
					<!-- Begin Sidebar -->
					<div id="sidebar" class="span3">
						<div class="sidebar-nav">
							<jdoc:include type="modules" name="position-8" style="xhtml" />
						</div>
					</div>
					<!-- End Sidebar -->
				<?php endif; ?>
				<main id="content" role="main" class="<?php echo $span; ?>">
					<!-- Begin Content -->
					<jdoc:include type="modules" name="position-3" style="xhtml" />
					<jdoc:include type="message" />
					<jdoc:include type="component" />
					<div class="clearfix"></div>
					<jdoc:include type="modules" name="position-2" style="none" />
					<!-- End Content -->
					<jdoc:include type="modules" name="my_instagram" style="none" />
				</main>
				<?php if ($position7ModuleCount) : ?>
					<div id="aside" class="span3">
						<!-- Begin Right Sidebar -->
						<jdoc:include type="modules" name="position-7" style="well" />
						<!-- End Right Sidebar -->
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
	
	<!-- Footer -->
	<footer class="footer" role="contentinfo">
		<div class="container<?php echo ($params->get('fluidContainer') ? '-fluid' : ''); ?>">
		<div class="footer-info">
			<a href="#top" class="footer-top" id="back-top">Вернуться наверх</a>
			<div class="footer-info__header">
				<p class="footer-info__name">Kirill Davydov. </p>
				<p class="footer-info__address">Kharkiv, Ukraine</p>
			</div>
			<div class="footer-contact footer-info__contact">
				<ul class="footer-contact__list unstyled">
					<li class="footer-contact__item"><a href="tel:+380637854874" class="footer-contact__link">+38 063 78 54 874</a></li>
					<li class="footer-contact__item"><a href="mailto:mr.britano@gmail.com" class="footer-contact__link">mr.britano@gmail.com</a></li>
					<li class="footer-contact__item">
						<ul class="soc-media__list unstyled">
							<li class="soc-media__item"><a target="_blank" href="https://www.instagram.com/britano.cr2/" class="soc-media__link"><i class="icon soc-media-icon icon-inst"></i></a></li>
							<!-- <li class="soc-media__item"><a href="#" class="soc-media__link"><i class="icon soc-media-icon icon-twitter"></i></a></li> -->
							<li class="soc-media__item"><a target="_blank" href="https://www.behance.net/britano" class="soc-media__link"><i class="icon soc-media-icon icon-be"></i></a></li>
							<!-- <li class="soc-media__item"><a href="#" class="soc-media__link"><i class="icon soc-media-icon icon-pint"></i></a></li> -->
							<li class="soc-media__item"><a target="_blank" href="https://www.linkedin.com/in/britano" class="soc-media__link"><i class="icon soc-media-icon icon-linkdn"></i></a></li>
						</ul>
					</li>
				</ul>
			</div>
		</div>	
			
			<a href="#top" class="top-btn">
				<i class="icon icon-left"></i>
			</a>

			<div class="footer-bottom">
				<p class="footer-bottom__copy">
					&copy; <?php echo date('Y'); ?> ORIGINAL IMAGES BY <?php echo $sitename; ?>
				</p>
				<a href="/" class="footer-bottom__logo">Britano</a>
				<p class="footer-bottom__dev">website developed by <a href="https://apsite.in.ua/" class="footer-bottom__btn">Apsite</a></p>
			</div>

		</div>
		<jdoc:include type="modules" name="footer" style="none" />
	</footer>
	<jdoc:include type="modules" name="debug" style="none" />

	<script src="/templates/britanoo/js/imagesloaded.min.js"></script>
	<script src="/templates/britanoo/js/masonry.min.js"></script>
	<script src="/templates/britanoo/js/jquery.magnific-popup.min.js"></script>
	<script src="/templates/britanoo/js/jquery.fancybox.min.js"></script>
	<script type="text/javascript" src="exform/exform.js"></script>
	<script src="/templates/britanoo/js/main.js"></script>
</body>
</html>
