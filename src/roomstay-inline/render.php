<?php
	if( isset( $attributes['locationId'] ) && !empty( $attributes['locationId'] ) ) {
		$location_id = $attributes['locationId'];

		$script = "";
		if( isset( $attributes['roomCode'] ) && !empty( $attributes['roomCode'] ) ) {
			$room_code = $attributes['roomCode'];
			$script = "<script type='text/javascript'>
				window.RoomstayRoomCode = '$room_code';
			</script>";
		}

		print "<div class=\"wp-block-roomstay-index\">";
			print "<div id=\"roomstay-booking-container\"></div>";
			print $script;
			print "<script src=\"https://clients.app.roomstay.io/clients/Heyscape/$location_id/inline.bundle.js\"></script>";
		print "</div>";
	}
