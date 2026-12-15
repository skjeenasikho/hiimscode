<?php

/**
 * Author: Avinash Kumar
 * Desc:Meeting Controller
 *
 */
class Meeting extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->helper('form');
		$this->load->library('session');
		$this->load->library('pagination');
		$this->load->library('Customlib');
		$this->load->library('sendsmslib');
		$this->load->library('Shorturl');
		$this->load->library('videosdklib');
		$this->load->helper(array('cookie', 'url'));
		$this->load->database();
		$this->load->model('Branch_model');
		$this->load->model('Logs_model');
		$this->load->model('Prebooking_model');
		$this->load->model('Registration_model');
		$this->load->model('Appointment_model');
		$this->load->model('Video_model');
		$this->load->model('Package_model');
		$this->load->model('Payment_model');
		$this->load->model('Configuration_model');
		$this->load->model('Consultancy_fees_model');
	}

	function meet()
	{
		$request         = $_GET;
		$meetingId       = $request['meeting_id'];
		$videoDetail     = $this->Video_model->get_meeting_detail($meetingId);
		$meetingDate     = strtotime($videoDetail['date_app']);
		$todayDate       = strtotime(date('y-m-d'));
		$timeToMeet      = false;
		$endMeet         = false;

		if ($meetingDate == $todayDate) {
			$currentTime = strtotime(date("h:i:sa"));
			$meetTime    = strtotime($videoDetail['time_slot']);
			$dateTo      = strtotime('+15 minutes', strtotime($videoDetail['time_slot']));

			if ($currentTime >= $meetTime && $currentTime <= $dateTo) {
				$timeToMeet = true;
			}

			if ($currentTime > $dateTo) {
				$endMeet = true;
			}
		}

		if ($videoDetail) {
			$data['meeting'] = [
				'consult'    => $videoDetail['doctor_name'],
				'meeting_id' => $videoDetail['meeting_id'],
				'host'       => $videoDetail['patient'],
			];
			$data['time_to_meet'] = $timeToMeet;
			$data['end_time']     = $endMeet;
		}

		// echo "<pre>"; print_R([$videoDetail, $data['time_to_meet']]);die;
		$data['_view']   = 'team/video/meeting';

		$this->load->view('layouts/meeting/body', $data);
	}

	function hostVideoMeeting()
	{
		$request         = $_GET;
		$meetingId       = $request['meeting_id'];
		$videoDetail     = $this->Video_model->get_meeting_detail($meetingId);
		if ($videoDetail) {

			$data['meeting'] = [
				'consult'    => $videoDetail['patient'],
				'meeting_id' => $videoDetail['meeting_id'],
				'host'       => $videoDetail['doctor'],
			];

			if (!$videoDetail['doctor_id']) {
				$videoDetail = [];
			}
		}

		$data['_view']   = 'team/video/meeting_doctor';
		$this->load->view('layouts/meeting/body', $data);
	}
}
//End of history controller