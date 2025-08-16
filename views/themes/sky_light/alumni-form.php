<div class="col-lg-12 col-md-12 col-sm-12 ">
	<h5 class="page-title mb-3"><?=strtoupper($page_title)?></h5>
	<div class="card rounded-0 border border-secondary mb-3">
		<div class="card-body">
			<form>
				<div class="form-group row mb-2">
					<label for="full_name" class="col-sm-3 control-label">Nomor telepon<span style="color: red">*</span></label>
					<div class="col-sm-9">
						<input type="text" class="form-control form-control-sm rounded-0 border border-secondary" id="full_name" name="full_name">
					</div>
				</div>
				
				<div class="form-group row mb-2">
					<label for="email" class="col-sm-3 control-label">NOMINAL <span style="color: red">*</span></label>
					<div class="col-sm-9">
						<input type="text" class="form-control form-control-sm rounded-0 border border-secondary" id="email" name="email">
					</div>
				</div>
				<div class="form-group row mb-2">
					<label for="phone" class="col-sm-3 control-label">PROVIDER</label>
					<div class="col-sm-9">
						<input type="text" class="form-control form-control-sm rounded-0 border border-secondary" id="phone" name="phone">
					</div>
				</div>
				
				<?php if (NULL !== __session('recaptcha_status') && __session('recaptcha_status') == 'enable') { ?>
					<input type="hidden" class="g-recaptcha-response" name="g-recaptcha-response">
				<?php } ?>
			</form>
		</div>
		<div class="card-footer">
			<div class="form-group row mb-0">
				<div class="offset-sm-3 col-sm-9">
					<button type="button" onclick="alumni_registration(); return false;" class="btn action-button rounded-0"><i class="fa fa-send"></i> Submit</button>
				</div>
			</div>
		</div>
	</div>
</div>
