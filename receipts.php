<div class="bdown">
	<form method="post" class="bdown" autocomplete="off">
		<?php
			include("bcont.php");
		?>
	</form>
</div>
<div class="header-content rec">
	<span>
		Detailed Summary
	</span>
	<div class="filters">
		<span id="filsrc">
			<span class="caption">Filter by Source</span>
			<select name="source" id="src">
				<option value="0">All</option>
				<?php
					$sel_src = "SELECT * FROM `fund_src`";
					$res = mysqli_query($conn, $sel_src);

					if($res){
						while($srcrow = mysqli_fetch_assoc($res)){
							?>
								<option value="<?= $srcrow["id"];?>">
									<?= $srcrow["src"];?>
								</option>
							<?php
						}
					}
				?>
			</select>
		</span>
		<span id="filxpn">
			<span class="caption">Filter by Expense Class</span>
			<select name="expense" id="xpn">
				<option value="0">All</option>
				<?php
					$sel_src = "SELECT * FROM `xpn_class`";
					$res = mysqli_query($conn, $sel_src);

					if($res){
						while($srcrow = mysqli_fetch_assoc($res)){
							?>
								<option value="<?= $srcrow["id"];?>">
									<?= $srcrow["class"];?>
								</option>
							<?php
						}
					}
				?>
			</select>
		</span>
		<span id="filcls">
			<span class="caption">Filter by Classification</span>
			<select name="class" id="cls">
				<option value="0">All</option>
				<?php
					$sel_src = "SELECT * FROM `bgt_class`";
					$res = mysqli_query($conn, $sel_src);

					if($res){
						while($srcrow = mysqli_fetch_assoc($res)){
							?>
								<option value="<?= $srcrow["id"];?>">
									<?= $srcrow["class"];?>
								</option>
							<?php
						}
					}
				?>
			</select>
		</span>
		<span id="reset">
			<button>
					Reset
			</button>
		</span>
	</div>
	<div class="form-container rec">
		<?php
			include("subrec.php");
		?>
	</div>
</div>