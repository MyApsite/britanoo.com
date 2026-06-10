<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_articles_category
 *
 * @copyright   (C) 2010 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

?>
<ul class="category-module<?php echo $moduleclass_sfx; ?> category-prev list-unstyled">
<?php foreach ($list as $item) : ?>
	<li class="category-prev__item">
		<?php $images = json_decode($item->images); ?>
		<?php if (isset($images->image_intro) && !empty($images->image_intro)) : ?>
			<a href="<?php echo $item->link; ?>" class="category-prev__link">
				<img class="category-prev__img" src="<?php echo htmlspecialchars($images->image_intro); ?>" alt="<?php echo htmlspecialchars($images->image_intro_alt); ?>" />
				<span class="category-prev__name"><?php echo $item->title; ?></span>
			</a>
		<?php endif; ?>
	</li>
<?php endforeach; ?>
</ul>
