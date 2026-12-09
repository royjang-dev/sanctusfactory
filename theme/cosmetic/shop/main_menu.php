<?php
	$sql1 = "SELECT * FROM g5_name WHERE id = 1";
	$nw1 = sql_fetch( $sql1 );
?>
<?php 
	$mAgent = array("iPhone","iPod","Android","Blackberry", 
        "Opera Mini", "Windows ce", "Nokia", "sony" );
    $chkMobile = false;
    for($i=0; $i<sizeof($mAgent); $i++){
        if(stripos( $_SERVER['HTTP_USER_AGENT'], $mAgent[$i] )){
            $chkMobile = true;
            break;
        }
    }
?>
<ul class="main_menu">
	<li>
		<?php if( $chkMobile ){?><a>Family</a><?php }else{?>
		<a href="/family.php" <?php if($company=="professor"||$company=="Research Associate Professor"||$company=="members"||$company=="Visiting Students"||$company=="alumni"||$bo_table=="activity") { ?> class="current" <?php } ?>>Family</a><?php }?>
		<ul class="sub_menu">
			<li <?php if($company=="professor") { ?> class="current" <?php } ?>><a href="/family.php">Professor</a></li>
			<li <?php if($company=="Research Associate Professor") { ?> class="current" <?php } ?>><a href="/family_01.php">Research Associate Professor</a></li>
			<li <?php if($company=="members") { ?> class="current" <?php } ?>><a href="/family_02.php">Members</a></li>
			<li <?php if($company=="Visiting Students") { ?> class="current" <?php } ?>><a href="/family_03.php">Visiting Students</a></li>
			<li <?php if($company=="alumni") { ?> class="current" <?php } ?>><a href="/family_04.php">Alumni</a></li>
			<li <?php if($bo_table=="activity") { ?> class="current" <?php } ?>><a href="/bbs/board.php?bo_table=activity">Activity</a></li>
		</ul>
	</li>
	<li>
		<?php if( $chkMobile ){?><a>Research</a><?php }else{?>
		<a href="/research.php" <?php if($company=="Research Areas" || $bo_table=="project"|| $bo_table=="demovideo"|| $company=="Related Links"|| $bo_table=="software"|| $company=="Research Areas") { ?> class="current" <?php } ?>>Research</a><?php }?>
		<ul class="sub_menu">
			<li <?php if($company=="Research Areas") { ?> class="current" <?php } ?>><a href="/research.php">Research Areas</a></li>
			<li class="r_sub_menu <?php if($bo_table=="project"||$bo_table=="project_2") { ?> current <?php } ?>"><a href="/bbs/board.php?bo_table=project">Projects</a>
				<?php if( !$chkMobile ){?>
				<ul class="ssub_menu">
					<li <?php if($sca=="Current Projects") { ?> class="current" <?php } ?>><a href="/bbs/board.php?bo_table=project&sca=Current%20Projects">Current</a></li>
					<li <?php if($sca=="Completed Projects") { ?> class="current" <?php } ?>><a href="/bbs/board.php?bo_table=project&sca=%20Completed%20Projects">Completed</a></li>
				</ul>
				<?php }?>
			</li>
			<li <?php if($bo_table=="demovideo") { ?> class="current" <?php } ?>><a href="/bbs/board.php?bo_table=demovideo">Demo Videos</a></li>
			<li <?php if($company=="Related Links") { ?> class="current" <?php } ?>><a href="/research_01.php">Related Links</a></li>
			<li <?php if($company=="Software") { ?> class="current" <?php } ?>><a href="/research_02.php">Software</a></li>
		</ul>
	</li>
	<li>
		<?php if( $chkMobile ){?><a>Publications</a><?php }else{?>
		<a href="/publications_01.php" <?php if($company=="International Conferences"||$company=="International Journals"||$company=="International Patents"||$company=="Domestic Journals"||$company=="Domestic Conferences"||$company=="Domestic Patents"||$company=="Book Chapters"||$company=="Softwares") { ?> class="current" <?php } ?>>Publications</a><?php }?>
		<ul class="sub_menu">
			<?php 
				$publication_menu_res = sql_query("SELECT * from g5_content_publications_menu order by seq desc ");
				while( $menuData = sql_fetch_array( $publication_menu_res ) )
				{
			?>
			<?php if( $menuData['id'] == 12 ){?>
			<li class="r_sub_menu" <?php if($company=="International Journals"||$company=="Domestic Journals") { ?> class="current" <?php } ?>><a href="/publications_01.php">Conferences/Journals</a>
				<?php if( !$chkMobile ){?>
				<ul class="ssub_menu">
					<li <?php if($company=="International Journals") { ?> class="current" <?php } ?>><a href="/publications_01.php">International</a></li>
					<li <?php if($company=="Domestic Journals") { ?> class="current" <?php } ?>><a href="/publications_03.php">Domestic</a></li>
				</ul>
				<?php }?>
			</li>
			<?php }else if( $menuData['id'] == 11 ){?>
			<li class="r_sub_menu" <?php if($company=="International Conferences"|| $company=="Domestic Conferences") { ?> class="current" <?php } ?>><a href="/publications.php"><?php echo $nw1['pre'];?></a>
				<?php if( 0 ){//!$chkMobile ){?>
				<ul class="ssub_menu">
					<li <?php if($company=="International Conferences") { ?> class="current" <?php } ?>><a href="/publications.php">International</a></li>
					<li <?php if($company=="Domestic Conferences") { ?> class="current" <?php } ?>><a href="/publications_04.php">Domestic</a></li>
				</ul>
				<?php }?>
			</li>	
			<?php }else if( $menuData['id'] == 10 ){?>
			<li class="r_sub_menu" <?php if($company=="International Patents"||$company=="Domestic Patents") { ?> class="current" <?php } ?>><a href="/publications_02.php">Patents</a>
				<?php if( !$chkMobile ){?>
				<ul class="ssub_menu">
					<li <?php if($company=="International Patents") { ?> class="current" <?php } ?>><a href="/publications_02.php">International</a></li>
					<li <?php if($company=="Domestic Patents") { ?> class="current" <?php } ?>><a href="/publications_05.php">Domestic</a></li>
				</ul>
				<?php }?>
			</li>
			<?php }else if( $menuData['id'] == 9 ){?>
			<li <?php if($company=="Book Chapters") { ?> class="current" <?php } ?>><a href="/publications_06.php">Book Chapters</a></li>
			<?php }else if( $menuData['id'] == 8 ){?>
			<li <?php if($company=="Softwares") { ?> class="current" <?php } ?>><a href="/publications_07.php">Softwares</a></li>
			<?php }?>
			<?php }?>
			<li <?php if($bo_table=="papers") { ?> class="current" <?php } ?>><a href="/bbs/board.php?bo_table=papers">Papers News</a></li>
		</ul>
	</li>
	<li><a <?php if($bo_table=="media") { ?> class="current" <?php } ?> href="/bbs/board.php?bo_table=media">Media</a></li>
	<li><a <?php if($company=="Lectures") { ?> class="current" <?php } ?> href="/lectures.php">Lectures</a></li>
	<li><a href="https://slsp.kaist.ac.kr/wiki/" target="_blank">Intranet</a></li>
</ul>