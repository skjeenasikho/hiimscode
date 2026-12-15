<div class="row">
	<div class="col-md-12">
		<div class="links index large-9 medium-8 columns content">
			<?php if (!empty($meeting)) { ?>
				<?php if (!$time_to_meet) { ?>
					<div class="banner text-center">
						<img class="desktop-logo" src="<?php echo base_url(); ?>public/uploads/hiims-Logo.png" alt="Desktop Logo">
					</div>
					<?php if ($end_time) { ?>
						<div class="links index large-9 medium-8 columns content text-center mt-1">
							<h3>Meeting time is over</h3>
						</div>
					<?php } else { ?>
						<div class="links index large-9 medium-8 columns content text-center mt-1">
							<h3>Wait for host to connect the meeting</h3>
						</div>
						<script>
						setTimeout(function(){
						   window.location.reload();
						}, 5000);
						</script>
					<?php } ?>

				<?php } else { ?>
					<script>
						var script = document.createElement("script");
						script.type = "text/javascript";

						script.addEventListener("load", function(event) {
							const config = {
								name: "<?php echo $meeting['host']; ?>",
								meetingId: "<?php echo $meeting['meeting_id']; ?>",
								apiKey: "<?php echo VIDEOSDK_API_KEY; ?>",

								containerId: null,

								micEnabled: true,
								webcamEnabled: true,
								participantCanToggleSelfWebcam: true,
								participantCanToggleSelfMic: true,

								chatEnabled: true,
								screenShareEnabled: true,
								raiseHandEnabled: true,
								brandingEnabled: true,
								brandLogoURL: "https://shuddhi.com/wp-content/uploads/2020/07/logo-01-1.png",
								brandName: "Consultation Meeting",
								poweredBy: false,
								permissions: {
									removeParticipant: false,
									endMeeting: false,
								},
								joinScreen: {
									visible: true, // Show the join screen ?
									title: "Consultation Meeting with <?php echo $meeting['consult']; ?>", // Meeting title
									//meetingUrl: window.location.href, // Meeting joining url
								},

							};
							const meeting = new VideoSDKMeeting();
							meeting.init(config);
						});

						script.src =
							"https://sdk.videosdk.live/rtc-js-prebuilt/0.3.29/rtc-js-prebuilt.js";
						document.getElementsByTagName("head")[0].appendChild(script);
					</script>
			<?php  }
			} else {
				echo '<div  class="links index large-9 medium-8 columns content text-center mt-5">';
				echo "<h3>NO  CONSULATION MEETING FOUND</h3>";
				echo '</div>';
			}	?>
		</div>
	</div>
</div>
