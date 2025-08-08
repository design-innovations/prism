<h3>How Can I Help You?</h3>
<form action="request_help.php" method="post" id="request_help">
	<div class="row requiredRow">
		<label for="txt_Name" id="Name-ariaLabel">Name</label>
		<input id="txt_Name" name="txt_Name" type="text" aria-labelledby="Name-ariaLabel" class="required" title="Name. This is a required field" />
	</div>
	<div class="row requiredRow">
		<label for="Email" id="Email-ariaLabel">Email</label>
		<input id="Email" name="Email" type="email" aria-labelledby="Email-ariaLabel" class="required" title="Name. This is a required field" />
	</div>
	<div class="row">
		<label for="PhoneNumber" id="PhoneNumber-ariaLabel">Phone Number</label>
		<input id="PhoneNumber" name="PhoneNumber" type="tel" aria-labelledby="PhoneNumber-ariaLabel" title="Name. This is a required field" />
	</div>
	<div class="row">
		<label for="txtarea_Howcanwehelpyou?" id="Howcanwehelpyou?-ariaLabel">How can we help you?</label>
		<textarea id="txtarea_Howcanwehelpyou?" name="txtarea_Howcanwehelpyou?" cols="20" rows="3" aria-labelledby="Howcanwehelpyou?-ariaLabel"></textarea>
	</div>
	<div class="row">
	<input type="submit" value="Request for Help" />
	</div>
</form>