<? snippet('head') ?>

	<body>

		<? snippet('nav') ?>
		
		<div class="wrapper" id="oeuvre">
		
		<div id="detail">
			<div class="img">
				<span class="text info"></span>
				<span class="cross"></span>
			</div>
		</div>
			
		<div id="container">
		</div>
			
		</div>
		<!-- /#wrapper -->
		
		
		<?
		// One section per visible page, matching the menu in snippets/nav.php.
		// New pages added in Kirby get a section automatically.
		// Text comes from the "Info" field (about blueprint) or else the "Text" field.
		foreach($pages->visible() as $section):
			if($section->uid() == 'oeuvre') continue; // oeuvre has its own grid section above
			$body = $section->info()->isNotEmpty() ? $section->info() : $section->text();
		?>
		<div class="wrapper" id="<?= $section->slug() ?>">

			<div id="container">
				<?= $body->kirbytext() ?>
			</div>
			<!-- /#container -->

		</div>
		<!-- /#wrapper -->

		<? if($section->uid() == 'info'): // "Kumulth" tab in the info submenu ?>
		<div class="wrapper" id="kumulth">

			<div id="container">
				<?= $section->kumulth()->kirbytext() ?>
			</div>
			<!-- /#container -->

		</div>
		<!-- /#wrapper -->
		<? endif ?>

		<? endforeach ?>

	</body>
	
</html>
