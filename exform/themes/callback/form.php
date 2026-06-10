<?php
if(!isset($_REQUEST["mf_path"]) && !isset($_REQUEST["mf_captcha_code"])) die("Restricted access");?>
<div class="exform_wrapper callback modal-box">
	<div class="container">
		<div class="modal-box__title"><?php echo $config->form_header;?></div>
		<form name="exform">
			<div class="inpt_wrpr">
				<div class="exform-input">
					<?php if(isset($field_value["name_err"])) :?><div class="err"><img src="<?php echo $_SESSION['mf_path'];?>imgs/error.gif" title="<?php echo $field_value["name_err"];?>" /></div><?php endif;?>
					<input type="text" name="mf_name" value="<?php echo $field_value["name"];?>" class="<?php echo $field_class["name"];?>" placeholder="<?php echo $config->name_title;?>" />
				</div>

				<div class="exform-input">
					<?php if(isset($field_value["phone_err"])) :?><div class="err"><img src="<?php echo $_SESSION['mf_path'];?>imgs/error.gif" title="<?php echo $field_value["phone_err"];?>" /></div><?php endif;?>
					<input type="text" name="mf_phone" value="<?php echo $field_value["phone"];?>" class="<?php echo $field_class["phone"];?>" placeholder="<?php echo $config->phone_title;?>" />
				</div>



				<div class="exform-input">
					<div class="mf_submit"><input type="submit" class="send_btn" value="<?php echo $config->submit_title;?>"></div>
					<input type="text" name="user_name" class="name" />
					<input type="hidden" name="mf_theme" value="<?php echo $_REQUEST["mf_theme"];?>" />
					<input type="hidden" name="send" value="yes" />
				</div>

				<?php if($config->enable_captcha) : ?>
				<div class="exf_captcha">
					<a href="#" title="<?php echo $config->captcha_refresh;?>" onclick="document.getElementById('mf_captcha_<?php echo $_REQUEST["mf_theme"];?>').src='<?php echo $_SESSION['mf_path'];?>captcha/securimage_show.php?' + Math.random(); return false"></a> 
					<input type="text" name="mf_captcha_code" size="10" maxlength="6" value="<?php echo $field_value["captcha"];?>"  placeholder="<?php echo $config->captcha_code;?>" class="<?php echo $field_class["captcha"];?>"/>
					<div class="captcha_img lading"><img class="brdrad7" id="mf_captcha_<?php echo $_REQUEST["mf_theme"];?>" src="<?php echo $_SESSION['mf_path'];?>captcha/securimage_show.php" alt="" /></div>
				</div>
				<div class="mf_clear"></div>
				<?php else : ?>
				<input type="hidden" name="mf_captcha_code" value="false" /> 
				<?php endif; ?>
			</div>
			<div class="mf_clear"></div>

			
			<div class="modal-box__item">
				<p class="">Или можете позвонить мне прямо сейчас</p>
				<p><a href="tel:+380637854874">+380 63 78 54 874</a></p>
			</div>
		</form>
		<div class="mf_submit"><input class="close_btn icon icon-close" type="button"></div>
	</div>
</div> 
