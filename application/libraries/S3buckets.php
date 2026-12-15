<?php
 defined('BASEPATH') OR exit('No direct script access allowed');
 
class S3buckets {
	private $CI;

   function __construct() {
       
       $this->CI =& get_instance();
       $this->CI->load->database();	
   }
   
    public function uploadS3Buckets($uploadedFilePath,$fileName,$awsFolder)
    {	
        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://app.bodyshudhi.com/api/v1/uploadfileaws',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => array('file' => new CURLFILE($uploadedFilePath, mime_content_type($uploadedFilePath), $fileName),'folderPath' => $awsFolder),
          CURLOPT_HTTPHEADER => array('Cookie: connect.sid=s%3AGPw1Q7xoE49_HXuyS9gRpXJ2ASkzdrPy.FKnmjmKEKzrSQ1wo6HnV78mktTfN4EMAFzKReg7E4e8'),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response); 
       }
       
       
public function uploadUrlS3Buckets($uploadedFilePath, $awsFolder)
    {
        $data = array(
            "file_url" => $uploadedFilePath,
            "upload_path" => $awsFolder
        );
       $jsonData = json_encode($data);
        $curl = curl_init();
        // Set cURL options
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://app.bodyshudhi.com/api/v1/uploads3', // API endpoint
            CURLOPT_RETURNTRANSFER => true, // Return the response as a string
            CURLOPT_ENCODING => '', // No encoding
            CURLOPT_MAXREDIRS => 10, // Max redirects
            CURLOPT_TIMEOUT => 0, // No timeout
            CURLOPT_FOLLOWLOCATION => true, // Follow redirects
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, // Use HTTP/1.1
            CURLOPT_CUSTOMREQUEST => 'POST', // POST request method
            CURLOPT_POSTFIELDS => $jsonData, // Send JSON-encoded data
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json' // Specify content type as JSON
            ),
        ));
        $response = curl_exec($curl);
        if ($response === false) {
            echo 'cURL Error: ' . curl_error($curl);
        } else {
            return json_decode($response);
        }
        curl_close($curl);
    }



}
?>