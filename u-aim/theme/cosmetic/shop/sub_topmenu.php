<?php if($company=="International Conferences" || $company=="Domestic Conferences") { ?>

<ul>
	<li <?php if($company=="International Conferences") { ?> class="on" <?php } ?>><a href="/publications.php">International</a></li>
	<li <?php if($company=="Domestic Conferences") { ?> class="on" <?php } ?>><a href="/publications_04.php">Domestic</a></li>
</ul>

<?php } ?>

<?php if($company=="International Journals"||$company=="Domestic Journals") { ?>

<ul class="left_sub_menu">
	<li <?php if($company=="International Journals") { ?> class="on" <?php } ?>><a href="/publications_01.php">International</a></li>
	<li <?php if($company=="Domestic Journals") { ?> class="on" <?php } ?>><a href="/publications_03.php">Domestic</a></li>
</ul>

<?php } ?>

<?php if($company=="International Patents"||$company=="Domestic Patents") { ?>

<ul class="left_sub_menu">
	<li <?php if($company=="International Patents") { ?> class="on" <?php } ?>><a href="/publications_02.php">International</a></li>
	<li <?php if($company=="Domestic Patents") { ?> class="on" <?php } ?>><a href="/publications_05.php">Domestic</a></li>
</ul>

<?php } ?>