<?php
	$keyword = $_GET['keyword'];
?>
<div id="sub_page">
	<div class="content">
		<div class="sub_cont">
			<h2 class="result_keyword"><span><?php echo $keyword;?></span>에 대한 검색결과입니다.</h2>	
			<div class="search_result">
				<?php
					// activity
					$sql = " SELECT * FROM g5_write_activity WHERE ( wr_subject like '%".$keyword."%' OR wr_content like '%".$keyword."%' ) ";
					$result = sql_query( $sql ); 
					if( $result->num_rows > 0 ){
				?>
				<dl>
					<a href='/bbs/board.php?bo_table=activity'><dt>Family - Activity</dt></a>
					<?php 
						$html = '';
						while( $data = sql_fetch_array( $result ) ){
						$html .= "<dd><a href='/bbs/board.php?bo_table=activity&wr_id=".$data['wr_id']."'>";
						if(strpos($data['wr_subject'], $keyword)===false){

						}else{
							$change = "<span>".$keyword."</span>";
							$cont = str_replace($keyword, $change, $data['wr_subject']);
							$html .= $cont.'<br>';
						} 
						if(strpos($data['wr_content'], $keyword)===false){

						}else{
							$change = "<span>".$keyword."</span>";
							$cont = str_replace($keyword, $change, $data['wr_content']);
							$html .= $cont.'<br>';
						}
						$html .= "</a></dd>";
					?>
					<?php 
						}
						echo $html;
					?>
				</dl>
				<?php }?>
				<?php
					// demovideo
					$sql = " SELECT * FROM g5_write_demovideo WHERE ( wr_subject like '%".$keyword."%' OR wr_content like '%".$keyword."%' ) ";
					$result = sql_query( $sql ); 
					if( $result->num_rows > 0 ){
				?>
				<dl>
					<a href='/bbs/board.php?bo_table=demovideo'><dt>Research - Demovideo</dt></a>
					<?php 
						$html = '';
						while( $data = sql_fetch_array( $result ) ){
						$html .= "<dd><a href='/bbs/board.php?bo_table=demovideo&wr_id=".$data['wr_id']."'>";
						if(strpos($data['wr_subject'], $keyword)===false){

						}else{
							$change = "<span>".$keyword."</span>";
							$cont = str_replace($keyword, $change, $data['wr_subject']);
							$html .= $cont.'<br>';
						} 
						if(strpos($data['wr_content'], $keyword)===false){

						}else{
							$change = "<span>".$keyword."</span>";
							$cont = str_replace($keyword, $change, $data['wr_content']);
							$html .= $cont.'<br>';
						}
						$html .= "</a></dd>";
					?>
					<?php 
						}
						echo $html;
					?>
				</dl>
				<?php }?>
				<?php
					// media
					$sql = " SELECT * FROM g5_write_media WHERE ( wr_subject like '%".$keyword."%' OR wr_content like '%".$keyword."%' ) ";
					$result = sql_query( $sql ); 
					if( $result->num_rows > 0 ){
				?>
				<dl>
					<a href='/bbs/board.php?bo_table=media'><dt>Media</dt></a>
					<?php 
						$html = '';
						while( $data = sql_fetch_array( $result ) ){
						$html .= "<dd><a href='/bbs/board.php?bo_table=media&wr_id=".$data['wr_id']."'>";
						if(strpos($data['wr_subject'], $keyword)===false){

						}else{
							$change = "<span>".$keyword."</span>";
							$cont = str_replace($keyword, $change, $data['wr_subject']);
							$html .= $cont.'<br>';
						} 
						if(strpos($data['wr_content'], $keyword)===false){

						}else{
							$change = "<span>".$keyword."</span>";
							$cont = str_replace($keyword, $change, $data['wr_content']);
							$html .= $cont.'<br>';
						}
						$html .= "</a></dd>";
					?>
					<?php 
						}
						echo $html;
					?>
				</dl>
				<?php }?>
				<?php
					// papers
					$sql = " SELECT * FROM g5_write_papers WHERE ( wr_subject like '%".$keyword."%' OR wr_content like '%".$keyword."%' ) ";
					$result = sql_query( $sql ); 
					if( $result->num_rows > 0 ){
				?>
				<dl>
					<a href='/bbs/board.php?bo_table=papers'><dt>Publications - papers</dt></a>
					<?php 
						$html = '';
						while( $data = sql_fetch_array( $result ) ){
						$html .= "<dd><a href='/bbs/board.php?bo_table=papers&wr_id=".$data['wr_id']."'>";
						if(strpos($data['wr_subject'], $keyword)===false){

						}else{
							$change = "<span>".$keyword."</span>";
							$cont = str_replace($keyword, $change, $data['wr_subject']);
							$html .= $cont.'<br>';
						} 
						if(strpos($data['wr_content'], $keyword)===false){

						}else{
							$change = "<span>".$keyword."</span>";
							$cont = str_replace($keyword, $change, $data['wr_content']);
							$html .= $cont.'<br>';
						}
						$html .= "</a></dd>";
					?>
					<?php 
						}
						echo $html;
					?>
				</dl>
				<?php }?>
				<?php
					// project
					$sql = " SELECT * FROM g5_write_project WHERE ( wr_subject like '%".$keyword."%' OR wr_content like '%".$keyword."%' ) ";
					$result = sql_query( $sql ); 
					if( $result->num_rows > 0 ){
				?>
				<dl>
					<a href='/bbs/board.php?bo_table=project'><dt>Research - project</dt></a>
					<?php 
						$html = '';
						while( $data = sql_fetch_array( $result ) ){
						$html .= "<dd><a href='/bbs/board.php?bo_table=project&wr_id=".$data['wr_id']."'>";
						if(strpos($data['wr_subject'], $keyword)===false){

						}else{
							$change = "<span>".$keyword."</span>";
							$cont = str_replace($keyword, $change, $data['wr_subject']);
							$html .= $cont.'<br>';
						} 
						if(strpos($data['wr_content'], $keyword)===false){

						}else{
							$change = "<span>".$keyword."</span>";
							$cont = str_replace($keyword, $change, $data['wr_content']);
							$html .= $cont.'<br>';
						}
						$html .= "</a></dd>";
					?>
					<?php 
						}
						echo $html;
					?>
				</dl>
				<?php }?>
				<!--dl>
					<dt>Family - Research Associate Professor</dt>
					<dd><span>인공지능</span> 유에임 내용입니다.</li></dd>
					<dd> 유에임 <span>인공지능</span>내용입니다.</li></dd>
					<dd><span>인공지능</span> 유에임 내용입니다.</li></dd>
					<dd> 유<span>인공지능</span>에임 내용입니다.</li></dd>
				</dl-->
			</div>
		</div>
	</div>
</div>