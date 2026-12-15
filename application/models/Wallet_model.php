    <?php

class Wallet_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function getPackage()
    {
        $result = $this->db->get('branch_package')->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function packageType($id)
    {
        $result =  $this->db->select('type, amount, id, months')
            ->where('id', $id)
            ->get('patient_wallet_package')->row();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getOnlyPackages($uhId)
    {
        $result =  $this->db->select('pwp.*,pwp.id as pwp_id,pw.id as pwid, pw.payment_method,pw.patient_id, pw.expire, pw.payment_image, pw.remaning_amount as pwrm, pw.status, pw.pending, registration.patient_type')
            ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('registration','registration.uhid = pw.patient_id','inner')
            ->where('patient_id', $uhId)
            // ->where('status', 1)
            // ->where('pw.expire >', date('Y-m-d'))
            ->where('pw.remaning_amount >', 0)
            ->order_by('pw.id', 'asc')
            ->get('patient_wallet as pw')->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getOnlyPackage($uhId, $selectedPack = "")
    {
        $this->db->select('pwp.*,pwp.id as pwp_id,pw.id as pwid, pw.payment_method,pw.patient_id, pw.expire, pw.payment_image, pw.remaning_amount as pwrm, pw.status, pw.pending, registration.patient_type');
        $this->db->where('pw.patient_id', $uhId);
        $this->db->where('pw.status', 1);

        if (!empty((decrypt($selectedPack)))) {
            $selectedPack = decrypt($selectedPack);
            $this->db->where('pw.id', $selectedPack);
        }

        $this->db->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
        ->join('registration','registration.uhid = pw.patient_id','inner');
        $this->db->order_by('pw.id', 'desc');
        $result = $this->db->get('patient_wallet as pw')->row();
        $db_error = $this->db->error();

        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function patientAddedPackage($uhid)
    {
        $this->db->select('pwp.*, pw.id as pwId');
        $this->db->where('patient_id', $uhid);
        $this->db->where('status', 1);

        $this->db->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner');
        $this->db->order_by('pw.id', 'desc');
        $result = $this->db->get('patient_wallet as pw')->result();

        $db_error = $this->db->error();

        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getPatientPackage($uhid)
    {
        $result = $result = $this->db->select("
                                registration.patient AS patient_name,
                                pwp.*,
                                pwp.id AS pwp_id,
                                pw.id AS pwid,
                                pw.payment_method,
                                pw.expire,
                                pw.created_at AS pwcreatedat,
                                pw.payment_image,
                                pw.remaning_amount AS pwrm,
                                pw.package_amount AS pkamt,
                                pw.offer_amount AS offamt,
                                pw.patient_id,
                                pw.status,
                                dr.name AS drName,
                                pw.pending,
                                patient_wallet_invoices.walletAmount,
                                smit_payload,
                                smit_status
                            ")
            ->select("IF(patient_wallet_refund.id IS NOT NULL, 1, 0) AS isRefund", false)
            ->where('pw.patient_id', $uhid)
            ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'left')
            ->join('doctor as dr', 'dr.id = pw.doctor_id', 'left')
            ->join('registration', 'registration.uhid = pw.patient_id', 'inner')
            ->join('patient_wallet_refund', 'patient_wallet_refund.patient_wallet_id = pw.id', 'left')
            ->join(
                "
                    (SELECT patient_wallet_id, 
                        COALESCE(
                            SUM(
                                CASE WHEN patient_wallet_invoices.transaction = 0 
                                    THEN (before_discount_ammount)
                                    WHEN patient_wallet_invoices.transaction = 1
                                    THEN  -(before_discount_ammount)
                                    END
                            )
                        ) as walletAmount
                        FROM patient_wallet_invoices where patient_id = '{$uhid}' GROUP BY patient_wallet_id) as patient_wallet_invoices",
                'patient_wallet_invoices.patient_wallet_id = pw.id',
                'left'
            )
            ->order_by('pw.id', 'desc')
            ->get('patient_wallet as pw')->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function viewPatientPackage($id)
    {
        $result =  $this->db->select('registration.patient as patient_name, pwp.*,pwp.id as pwp_id,pw.id as pwid, pw.id,
                                    pw.payment_method, pw.expire,pw.created_at as pwcreatedat, pw.payment_image, pw.remaning_amount as pwrm, pw.patient_id, pw.status, dr.name as drName, pw.pending, users.name as added_by, pw.transaction, pw.campaign as pwcampaign, pw.remark, pw.staff_name, pw.staff_code, pw.payment')
            ->where('pw.id', $id)
            ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('doctor as dr', 'dr.id = pw.doctor_id', 'left')
            ->join('registration', 'registration.uhid = pw.patient_id', 'inner')
            ->join('users', 'users.id = pw.user_id', 'left')
            ->order_by('pw.id', 'desc')
            ->get('patient_wallet as pw')->row();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getPatientId($appointmentId)
    {
        $result = $this->db->select('patient_id')->where('id', $appointmentId)
            ->get('appointment')->row();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result->patient_id;
    }

    function insertPatientWalletInvoice($data)
    {
        $this->db->insert('patient_wallet_invoices', $data);
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
    }

    function getPackageByUhid($where, $select)
    {
        $this->db->select($select);
        $result = $this->db->where($where)
            ->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id', 'inner')
            ->order_by('patient_wallet.id', 'desc')
            ->get('patient_wallet')->row();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $result;
    }

    function patientWalletDetails($id, $select = [])
    {
        if ($select) {
            $select = implode(',', $select);
            $this->db->select("{$select}");
        }
        $result = $this->db->where('id', $id)
            ->get('patient_wallet')->row();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $result;
    }

    function updateWalletAmount($id, $remaning, $status = 1)
    {
        $result = $this->db->where('id', $id)
            ->update('patient_wallet', ['remaning_amount' => $remaning, 'status' => $status]);
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $result;
    }

    function getPatientWalletInvoices($appId)
    {
        $result = $this->db->select('patient_wallet_invoices.*, users.name')
            ->where(['patient_id' => $appId])
            ->join('users', 'users.id = patient_wallet_invoices.user_id')
            ->order_by('id', 'desc')
            ->get('patient_wallet_invoices')->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getPatientDetails($id)
    {
        $result = $this->db->where('uhid', $id)
            ->get('registration')->row();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $result;
    }

    function checkExistPayment($POST)
    {
        $boolean =  false;
        $result = $this->db->where('patient_id', $POST)->get('patient_wallet')->row();
        if ($result && $result->pending == 0 && $result->remaning_amount <= 2000) {
            $boolean =  true;
        } elseif (!$result) {
            $boolean = true;
        }

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $boolean;
    }

    function updateWalletPack($POST)
    {
        $data = [
            'status' => 0,
            'remaning_amount' => 0
        ];
        $this->db->set($data);
        $this->db->from('patient_wallet');
        $this->db->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id');
        $this->db->where(['patient_id' => $POST['patient_id'], 'isDiabetesPack' => $POST['isDiabetesPack']]);
    }

    function getInstallment($uhid)
    {

        $result = $this->db->select('pwi.*, branch.name, users.name as addedBy')->where('uhid', $uhid)
            ->join('branch', 'branch.id = pwi.branch_id', 'left')
            ->join('users', 'users.id = pwi.added_by', 'inner')
            ->order_by('pwi.created_at', 'desc')
            ->get('patient_wallet_installment as pwi')->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $result;
    }


    function countPatientPackageReport($params)
    {

        $startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($params['end_date']));
        if ($params['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($params['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }



        $result =  $this->db->select('registration.patient as patient_name,registration.contact_number, pwp.*, pwp.id as pwp_id,pw.id as pwid, pw.patient_id as patientUhid,
        pw.payment_method, pw.expire, pw.payment_image, pw.remaning_amount as pwrm, pw.patient_id, pw.status, pw.created_at as pwcreated_at, pw.deliveryCharge, pw.remark as pwremark,
        doctor.name as dName, branch.name as bName,branch.branch_user, users.branch_id, pw.pending, 
        patient_wallet_refund.refund_amount, patient_wallet_refund.reason, (CASE WHEN patient_wallet_refund.refund_amount IS NULL THEN "NO" ELSE "YES" END) AS is_refund, 
        (CASE  WHEN patient_wallet_refund.status = 0 THEN "RESUEST SEND" 
        WHEN patient_wallet_refund.status = 1 THEN "APPROVED"
        WHEN patient_wallet_refund.status = 2 THEN "REFUNDED"
        ELSE "N/A"
        END 
        ) as refundStatus, revisitPatient.isReVisit');

        $result = $result->select('patient_wallet_invoices.orderId as orderId, patient_wallet_invoices.response_id as ksId,
        patient_wallet_invoices.created_at as orderDate, doctor.emp_id');

        if (in_array('advance', $params['reportName'])) {
            $result = $result->select('pwInstall.depositAmount');
        }
        $result = $result->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('registration', 'registration.uhid = pw.patient_id', 'left')
            ->join('doctor', 'doctor.id = pw.doctor_id', 'left')
            ->join('users', 'pw.user_id = users.id', 'left')
            ->join('branch', 'branch.id = users.branch_id', 'left')
            ->join('patient_wallet_refund', 'patient_wallet_refund.patient_wallet_id = pw.id', 'left')

            ->join('(SELECT MIN(orders.id) as orderId, orders.response_id, orders.created_at, patient_wallet_id FROM patient_wallet_invoices INNER JOIN orders ON orders.id = patient_wallet_invoices.order_id GROUP BY patient_id ORDER BY patient_wallet_invoices.order_id ) as patient_wallet_invoices', 'patient_wallet_invoices.patient_wallet_id = pw.id', 'left')

            ->join(
                "(SELECT COUNT(patient_id) as isReVisit,created_at, patient_id FROM patient_wallet 
                                WHERE created_at BETWEEN '{$startDate}' AND '{$endDate}' GROUP BY patient_id  ) as revisitPatient",
                'revisitPatient.patient_id = pw.patient_id',
                'left'
            );

        if (in_array('advance', $params['reportName'])) {
            $result = $result->join('(SELECT SUM(deposit) as depositAmount, wallet_id FROM patient_wallet_installment  GROUP BY wallet_id) as pwInstall', 'pwInstall.wallet_id = pw.id', 'left');
        }

        if ($params['patient_wallet_type'] != 'all') {
            $result = $result->where('pw.patient_id', $params['uhid']);
        }
        if ($params['branch_id'] != 0 && _allSession()['id'] != 703) {
            $result = $result->where('registration.branch_id', $params['branch_id']);
        }

        if (isset($params['reportName'])) {
            $result = $result->where_in('pwp.sanklp_type', $params['reportName']);
        }

        $this->db->limit(1);
        $result = $result->where("pw.created_at BETWEEN '{$startDate}' AND '{$endDate}'")
            ->order_by('pw.created_at', 'ASC')
            ->get('patient_wallet as pw')->result();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getPatientPackageReport_count($params)
    {

        $startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($params['end_date']));
        if ($params['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($params['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }


        $result =  $this->db->select('registration.patient as patient_name,registration.contact_number, pwp.*, pwp.id as pwp_id,pw.id as pwid, pw.patient_id as patientUhid,
        pw.payment_method, pw.expire, pw.payment_image, pw.remaning_amount as pwrm, pw.patient_id, pw.status, pw.created_at as pwcreated_at, pw.deliveryCharge, pw.remark as pwremark,
        doctor.name as dName, branch.name as bName,branch.branch_user, users.branch_id, pw.pending, 
        patient_wallet_refund.refund_amount, patient_wallet_refund.reason, (CASE WHEN patient_wallet_refund.refund_amount IS NULL THEN "NO" ELSE "YES" END) AS is_refund, 
        (CASE  WHEN patient_wallet_refund.status = 0 THEN "RESUEST SEND" 
        WHEN patient_wallet_refund.status = 1 THEN "APPROVED"
        WHEN patient_wallet_refund.status = 2 THEN "REFUNDED"
        ELSE "N/A"
        END 
        ) as refundStatus, revisitPatient.isReVisit');

        $result = $result->select('patient_wallet_invoices.orderId as orderId, patient_wallet_invoices.response_id as ksId,
        patient_wallet_invoices.created_at as orderDate, doctor.emp_id');

        // if( in_array('advance', $params['reportName'])  ){
        // $result = $result->select('pwInstall.depositAmount');
        // }
        $result = $result->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('registration', 'registration.uhid = pw.patient_id', 'left')
            ->join('doctor', 'doctor.id = pw.doctor_id', 'left')
            ->join('users', 'pw.user_id = users.id', 'left')
            ->join('branch', 'branch.id = users.branch_id', 'left')
            ->join('patient_wallet_refund', 'patient_wallet_refund.patient_wallet_id = pw.id', 'left')

            ->join('(SELECT MIN(orders.id) as orderId, orders.response_id, orders.created_at, patient_wallet_id FROM patient_wallet_invoices INNER JOIN orders ON orders.id = patient_wallet_invoices.order_id GROUP BY patient_id ORDER BY patient_wallet_invoices.order_id ) as patient_wallet_invoices', 'patient_wallet_invoices.patient_wallet_id = pw.id', 'left')

            ->join(
                "(SELECT COUNT(patient_id) as isReVisit,created_at, patient_id FROM patient_wallet 
                                WHERE created_at BETWEEN '{$startDate}' AND '{$endDate}' GROUP BY patient_id  ) as revisitPatient",
                'revisitPatient.patient_id = pw.patient_id',
                'left'
            );

        // if( in_array('advance', $params['reportName'])  ){
        // $result = $result->join('(SELECT SUM(deposit) as depositAmount, wallet_id FROM patient_wallet_installment  GROUP BY wallet_id) as pwInstall', 'pwInstall.wallet_id = pw.id', 'left');
        // }

        if ($params['patient_wallet_type'] != 'all') {
            $result = $result->where('pw.patient_id', $params['uhid']);
        }
        if ($params['branch_id'] != 0 && _allSession()['id'] != 703) {
            $result = $result->where('registration.branch_id', $params['branch_id']);
        }

        if (isset($params['reportName'])) {
            $result = $result->where_in('pwp.sanklp_type', $params['reportName']);
        }
        //$this->db->limit(1);
        $result = $result->where("pw.created_at BETWEEN '{$startDate}' AND '{$endDate}'")
            ->order_by('pw.created_at', 'ASC')
            ->get('patient_wallet as pw')->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getPatientPackageReport($params)
    {

        $startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($params['end_date']));
        if ($params['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($params['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }


        $result =  $this->db->select('registration.patient as patient_name,registration.contact_number, pwp.*, pwp.id as pwp_id,pw.id as pwid, pw.patient_id as patientUhid,
        pw.payment_method, pw.expire, pw.payment_image, pw.remaning_amount as pwrm, pw.patient_id, pw.status, pw.created_at as pwcreated_at, pw.deliveryCharge, pw.remark as pwremark,
        doctor.name as dName, branch.name as bName, branch.branch_name as new_branch_name, branch.branch_code_new as branch_code, branch.state as branch_state, branch.branch_user, users.branch_id, pw.pending, 
        patient_wallet_refund.refund_amount, patient_wallet_refund.reason, (CASE WHEN patient_wallet_refund.refund_amount IS NULL THEN "NO" ELSE "YES" END) AS is_refund, 
        (CASE  WHEN patient_wallet_refund.status = 0 THEN "RESUEST SEND" 
        WHEN patient_wallet_refund.status = 1 THEN "APPROVED"
        WHEN patient_wallet_refund.status = 2 THEN "REFUNDED"
        ELSE "N/A"
        END 
        ) as refundStatus, revisitPatient.isReVisit, pw.patient_type as pType');

        $result = $result->select('patient_wallet_invoices.orderId as orderId, patient_wallet_invoices.response_id as ksId,
        patient_wallet_invoices.created_at as orderDate, doctor.emp_id, pw.staff_name, pw.staff_code');

        // if( in_array('advance', $params['reportName'])  ){
        $result = $result->select('pwInstall.depositAmount, orderAmount, depositAmountByDate');
        // }
        $result = $result->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('registration', 'registration.uhid = pw.patient_id', 'left')
            ->join('doctor', 'doctor.id = pw.doctor_id', 'left')
            ->join('users', 'pw.user_id = users.id', 'left')
            ->join('branch', 'branch.id = users.branch_id', 'left')
            ->join('(SELECT SUM(refund_amount) as refund_amount, patient_wallet_id, reason, status FROM patient_wallet_refund GROUP BY patient_wallet_id) as patient_wallet_refund', 'patient_wallet_refund.patient_wallet_id = pw.id', 'left')

            ->join('(SELECT MIN(orders.id) as orderId, orders.response_id, orders.created_at, patient_wallet_id FROM patient_wallet_invoices INNER JOIN orders ON orders.id = patient_wallet_invoices.order_id GROUP BY patient_id ORDER BY patient_wallet_invoices.order_id ) as patient_wallet_invoices', 'patient_wallet_invoices.patient_wallet_id = pw.id', 'left')

            ->join(
                "(SELECT COUNT(patient_id) as isReVisit,created_at, patient_id FROM patient_wallet 
                                WHERE created_at BETWEEN '{$startDate}' AND '{$endDate}' GROUP BY patient_id  ) as revisitPatient",
                'revisitPatient.patient_id = pw.patient_id',
                'left'
            )
            ->join("(SELECT patient_wallet_invoices.patient_wallet_id, 
                    COALESCE(
                        SUM(
                            CASE 
                                WHEN patient_wallet_invoices.transaction = 0 THEN (after_discount_amount) 
                                WHEN patient_wallet_invoices.transaction = 1 THEN -(after_discount_amount) ELSE 0 END), 0) as orderAmount 
                                FROM patient_wallet_invoices  
                                WHERE created_at <= '{$endDate}'
                                GROUP BY patient_wallet_id) as balanceTable", 'balanceTable.patient_wallet_id = pw.id', 'left');

        // if( in_array('advance', $params['reportName'])  ){
        $result = $result->join('(SELECT SUM(deposit) as depositAmount, wallet_id FROM patient_wallet_installment  GROUP BY wallet_id) as pwInstall', 'pwInstall.wallet_id = pw.id', 'left');

        $result = $result->join("(SELECT SUM(deposit) as depositAmountByDate, wallet_id FROM patient_wallet_installment WHERE created_at <= '{$endDate}' GROUP BY wallet_id) as pwInstall2", 'pwInstall2.wallet_id = pw.id', 'left');

        // }

        if ($params['patient_wallet_type'] != 'all') {
            $result = $result->where('pw.patient_id', $params['uhid']);
        }
        if ($params['branch_id'] != 0 && $params['user_id'] != 703) {
            //$result = $result->where('registration.branch_id',$params['branch_id']);    
            $result = $result->where('users.branch_id', $params['branch_id']);
        }
        if (isset($params['reportName'])) {
            $result = $result->where_in('pwp.sanklp_type', $params['reportName']);
        } else {
            $result = $result->where_not_in('pwp.sanklp_type', ['mmb', 'advance', 'mmb-non']);
        }
        $result = $result->where("pw.created_at BETWEEN '{$startDate}' AND '{$endDate}'")
            ->order_by('pw.created_at', 'ASC')
            ->get('patient_wallet as pw')->result();

        //echo $this->db->last_query();die;

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }


    function getPatientMudhumehReportCount($params)
    {
        $startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($params['end_date']));
        if ($params['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($params['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        $result =  $this->db->select('registration.patient as patient_name,registration.contact_number, pwp.*, pwp.id as pwp_id,pw.id as pwid, pw.patient_id as patientUhid,
         pw.payment_method, pw.expire, pw.payment_image, pw.remaning_amount as pwrm, pw.patient_id, pw.status, pw.created_at as pwcreated_at, pw.deliveryCharge, pw.remark as pwremark,
             doctor.name as dName, branch.name as bName,branch.branch_user, users.branch_id, pw.pending, 
             patient_wallet_refund.refund_amount, patient_wallet_refund.reason, (CASE WHEN patient_wallet_refund.refund_amount IS NULL THEN "NO" ELSE "YES" END) AS is_refund, 
             (CASE  WHEN patient_wallet_refund.status = 0 THEN "RESUEST SEND" 
                    WHEN patient_wallet_refund.status = 1 THEN "APPROVED"
                    WHEN patient_wallet_refund.status = 2 THEN "REFUNDED"
                    ELSE "N/A"
                    END 
                    ) as refundStatus, revisitPatient.isReVisit');

        $result = $result->select('patient_wallet_invoices.orderId as orderId, patient_wallet_invoices.response_id as ksId,
                                     patient_wallet_invoices.created_at as orderDate, doctor.emp_id');
        $result = $result->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('registration', 'registration.uhid = pw.patient_id', 'left')
            ->join('doctor', 'doctor.id = pw.doctor_id', 'left')
            ->join('users', 'pw.user_id = users.id', 'left')
            ->join('branch', 'branch.id = users.branch_id', 'left')
            ->join('patient_wallet_refund', 'patient_wallet_refund.patient_wallet_id = pw.id', 'left')

            ->join('(SELECT MIN(orders.id) as orderId, orders.response_id, orders.created_at, patient_wallet_id FROM patient_wallet_invoices INNER JOIN orders ON orders.id = patient_wallet_invoices.order_id GROUP BY patient_id ORDER BY patient_wallet_invoices.order_id ) as patient_wallet_invoices', 'patient_wallet_invoices.patient_wallet_id = pw.id', 'left')

            ->join(
                "(SELECT COUNT(patient_id) as isReVisit,created_at, patient_id FROM patient_wallet 
                                WHERE created_at BETWEEN '{$startDate}' AND '{$endDate}' GROUP BY patient_id  ) as revisitPatient",
                'revisitPatient.patient_id = pw.patient_id',
                'left'
            );


        if ($params['type'] != 'all') {
            $result = $result->where('pw.patient_id', $params['uhid']);
        }

        if ($params['branch_id'] != 0 &&  _allSession()['id'] != '395') {
            $result = $result->where('registration.branch_id', $params['branch_id']);
        }
        $this->db->limit(1);

        $result = $result->where("pw.created_at BETWEEN '{$startDate}' AND '{$endDate}'")
            ->where("pwp.isDiabetesPack", 1)
            ->order_by('pw.created_at', 'ASC')
            ->get('patient_wallet as pw')->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getPatientMudhumehReport($params)
    {
        $startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($params['end_date']));
        if ($params['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($params['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        $result =  $this->db->select('registration.patient as patient_name,registration.contact_number, pwp.*, pwp.id as pwp_id,pw.id as pwid, pw.patient_id as patientUhid,
         pw.payment_method, pw.expire, pw.payment_image, pw.remaning_amount as pwrm, pw.patient_id, pw.status, pw.created_at as pwcreated_at, pw.deliveryCharge, pw.remark as pwremark,
             doctor.name as dName, branch.name as bName, branch.branch_name as new_branch_name, branch.branch_code_new as branch_code, branch.state as branch_state, branch.branch_user, users.branch_id, pw.pending, 
             patient_wallet_refund.refund_amount, patient_wallet_refund.reason, (CASE WHEN patient_wallet_refund.refund_amount IS NULL THEN "NO" ELSE "YES" END) AS is_refund, 
             (CASE  WHEN patient_wallet_refund.status = 0 THEN "RESUEST SEND" 
                    WHEN patient_wallet_refund.status = 1 THEN "APPROVED"
                    WHEN patient_wallet_refund.status = 2 THEN "REFUNDED"
                    ELSE "N/A"
                    END 
                    ) as refundStatus, revisitPatient.isReVisit');

        $result = $result->select('patient_wallet_invoices.orderId as orderId, patient_wallet_invoices.response_id as ksId,
                                     patient_wallet_invoices.created_at as orderDate, doctor.emp_id');
        $result = $result->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('registration', 'registration.uhid = pw.patient_id', 'left')
            ->join('doctor', 'doctor.id = pw.doctor_id', 'left')
            ->join('users', 'pw.user_id = users.id', 'left')
            ->join('branch', 'branch.id = users.branch_id', 'left')
            ->join('patient_wallet_refund', 'patient_wallet_refund.patient_wallet_id = pw.id', 'left')

            ->join('(SELECT MIN(orders.id) as orderId, orders.response_id, orders.created_at, patient_wallet_id FROM patient_wallet_invoices INNER JOIN orders ON orders.id = patient_wallet_invoices.order_id GROUP BY patient_id ORDER BY patient_wallet_invoices.order_id ) as patient_wallet_invoices', 'patient_wallet_invoices.patient_wallet_id = pw.id', 'left')

            ->join(
                "(SELECT COUNT(patient_id) as isReVisit,created_at, patient_id FROM patient_wallet 
                                WHERE created_at BETWEEN '{$startDate}' AND '{$endDate}' GROUP BY patient_id  ) as revisitPatient",
                'revisitPatient.patient_id = pw.patient_id',
                'left'
            );


        if ($params['type'] != 'all') {
            $result = $result->where('pw.patient_id', $params['uhid']);
        }

        if ($params['branch_id'] != 0 &&  _allSession()['id'] != '395') {
            $result = $result->where('registration.branch_id', $params['branch_id']);
        }
        $result = $result->where("pw.created_at BETWEEN '{$startDate}' AND '{$endDate}'")
            ->where("pwp.isDiabetesPack", 1)
            ->order_by('pw.created_at', 'ASC')
            ->get('patient_wallet as pw')->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function refundToWallet($refundData, $amountType)
    {
        $patientWalletInvoices = $this->db->select('patient_wallet_invoices.*, patient_wallet.remaning_amount, patient_wallet_package.discount')
            ->where('order_id', $refundData['order_id'])
            ->join('patient_wallet', 'patient_wallet.id = patient_wallet_invoices.patient_wallet_id')
            ->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id')
            ->order_by('id', 'desc')
            ->get('patient_wallet_invoices')->row();
        $before_discount_amount = $refundData['refund_price'] / (1 - ($patientWalletInvoices->discount / 100));
        if ($patientWalletInvoices) {
            $refundWalletInvoice = [
                'user_id'    => $patientWalletInvoices->user_id,
                'patient_id' => $patientWalletInvoices->patient_id,
                'patient_wallet_id' => $patientWalletInvoices->patient_wallet_id,
                'order_id' => $refundData['order_id'],
                'invoice_id' => $patientWalletInvoices->invoice_id,
                'full_deduction' => 1,
                'before_discount_ammount' => $before_discount_amount,
                'after_discount_amount' => $refundData['refund_price'],
                'transaction' => 1,
            ];
            $this->db->where('id', $patientWalletInvoices->patient_wallet_id)
                ->update('patient_wallet', ['remaning_amount' => ($patientWalletInvoices->remaning_amount + $refundData['refund_price'])]);
            $this->db->insert('patient_wallet_invoices', $refundWalletInvoice);
        }
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
    }

    function refundSingleMedicine($POST)
    {
        $details = $this->db->select('patient_wallet_invoices.*, patient_wallet.remaning_amount, patient_wallet_package.discount')
            ->where(['order_id' => $POST['order_id'], 'patient_wallet_invoices.transaction' => 0])
            ->join('patient_wallet', 'patient_wallet.id = patient_wallet_invoices.patient_wallet_id')
            ->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id')
            ->order_by('id', 'desc')
            ->get('patient_wallet_invoices')->result();

        usort($details, function ($a, $b) {
            return $a->after_discount_amount <=> $b->after_discount_amount;
        });
        $updationWallet = [];
        if ($details) {
            $orderPrice = $POST['refund_price'];
            usort($details, function ($a, $b) {
                return $a->patient_wallet_id <=> $b->patient_wallet_id;
            });
            foreach ($details as $key => $value) {
                if ($value->after_discount_amount > $orderPrice) {
                    $before_discount_ammount = $orderPrice / (1 - $value->discount / 100);
                    $updationWallet[] = [
                        'user_id'    => $value->user_id,
                        'patient_id' => $value->patient_id,
                        'patient_wallet_id' => $value->patient_wallet_id,
                        'order_id' => $POST['order_id'],
                        'invoice_id' => $value->invoice_id,
                        'full_deduction' => 1,
                        'before_discount_ammount' => _nf($before_discount_ammount),
                        'after_discount_amount' => $orderPrice,
                        'transaction' => 1,
                        'remaning_amount' => ($value->remaning_amount + $orderPrice)
                    ];
                    break;
                } else {
                    $orderPrice = _nf($orderPrice - $value->after_discount_amount);
                    $updationWallet[] = [
                        'user_id'    => $value->user_id,
                        'patient_id' => $value->patient_id,
                        'patient_wallet_id' => $value->patient_wallet_id,
                        'order_id' => $POST['order_id'],
                        'invoice_id' => $value->invoice_id,
                        'full_deduction' => 1,
                        'before_discount_ammount' => $value->before_discount_ammount,
                        'after_discount_amount' => $value->after_discount_amount,
                        'transaction' => 1,
                        'remaning_amount' => ($value->remaning_amount + $value->after_discount_amount)
                    ];
                }
            }
        }

        if ($updationWallet) {
            foreach ($updationWallet as $value) {
                $this->db->where('id', $value['patient_wallet_id'])
                    ->update('patient_wallet', [
                        'remaning_amount' => $value['remaning_amount'],
                        "status" => 1
                    ]);
            }
            $this->db->insert_batch('patient_wallet_invoices', $updationWallet);
        }
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
    }

    function getRow($where, $table, $select = '*')
    {
        $result = $this->db->select($select)
            ->where($where)->order_by('id', 'desc')
            ->get($table)->row();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function updateRow($where, $table, $set)
    {
        $result = $this->db->where($where)
            ->update($table, $set);
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getRefundDetailsOld($id)
    {

        $result = $this->db->select('pwi.id as pwiId, pwi.before_discount_ammount, pwi.after_discount_amount, pwp.type, pwp.discount, pwp.amount, pw.*, balanceTable.remainig_balance as totalMedicineAmount, pwp.sanklp_type')
            ->join('patient_wallet_package pwp', 'pw.package_id = pwp.id', 'left')
            ->join('patient_wallet_invoices pwi', 'pwi.patient_wallet_id = pw.id', 'left')
            ->join('(SELECT patient_wallet_invoices.patient_wallet_id, 
                    COALESCE(
                        SUM(
                            CASE 
                                WHEN patient_wallet_invoices.transaction = 0 THEN (before_discount_ammount) 
                                WHEN patient_wallet_invoices.transaction = 1 THEN -(before_discount_ammount) ELSE 0 END), 0) as remainig_balance 
                                FROM patient_wallet_invoices  
                                GROUP BY patient_wallet_id) as balanceTable', 'balanceTable.patient_wallet_id = pw.id', 'left')

            //->where(['pw.patient_id' => $uhid, 'full_deduction' => 1 ])
            ->where(['pw.id' => $id, 'full_deduction' => 1])
            ->order_by('pw.id', 'desc')
            ->get('patient_wallet pw')->result();
        if (!$result) {
            $result = $this->db->select('pwp.amount as before_discount_ammount, pw.remaning_amount as after_discount_amount, pwp.type, pwp.discount, pwp.amount, pw.*')
                ->join('patient_wallet_package pwp', 'pw.package_id = pwp.id', 'left')
                ->where(['pw.id' => $id, 'status' => 1])
                ->order_by('pw.id', 'desc')
                ->get('patient_wallet pw')->result();
        }
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getRefundDetails($id)
    {
        $result = $this->db->select('pwp.type, pwp.discount, pwp.amount, pw.*, pwp.sanklp_type, 
                        pwi.orderHistory,
                        pwinstall.paymentHistory, pwp.min, pwp.max, pwp.benefit')
            ->join('patient_wallet_package as pwp', 'pw.package_id = pwp.id', 'left')
            ->join('(
                            SELECT 
                                patient_wallet_id,
                                JSON_ARRAYAGG(
                                    JSON_OBJECT(
                                        "order_id", order_id,
                                        "MRP", before_discount_ammount,
                                        "discount", before_discount_ammount - after_discount_amount,
                                        "price", after_discount_amount,
                                        "outstanding", outstandingAmount,
                                        "refundStatus", transaction
                                    )
                                ) AS orderHistory
                            FROM patient_wallet_invoices
                            GROUP BY patient_wallet_id
                            ) AS pwi', 'pwi.patient_wallet_id = pw.id', 'left')
            ->join('(
                            SELECT 
                                wallet_id,
                                JSON_ARRAY(
                                    JSON_OBJECT(
                                        "wallet_id", wallet_id,
                                        "deposit", deposit
                                    )
                                ) AS paymentHistory
                            FROM patient_wallet_installment
                            GROUP BY wallet_id
                            ) AS pwinstall', 'pwinstall.wallet_id = pw.id', 'left')
            ->where(['pw.id' => $id])
            ->order_by('pw.id', 'desc')
            ->get('patient_wallet pw')->row();
        return $result;
    }

    function getPatientWalletRefund($appId)
    {
        $result = $this->db->select('patient_wallet_refund.*, requestUser.name as requestName, approvedUser.name as approvedName')->where(['patient_id' => $appId])
            ->join('users as requestUser', 'requestUser.id = patient_wallet_refund.request', 'left')
            ->join('users as approvedUser', 'approvedUser.id = patient_wallet_refund.approved', 'left')
            ->order_by('id', 'desc')
            ->get('patient_wallet_refund')->result();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }



        return $result;
    }

    function getDoctors($branchId)
    {
        $result = $this->db->select('name, id')
            ->where('branch_id', $branchId)
            ->get('doctor')->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getPermissions()
    {
        $result = $this->db->select('pwrp.*, branch.name')
            ->join('branch', 'branch.id = pwrp.branch_id')
            ->get('patient_wallet_refund_permissions as pwrp')
            ->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function refundAccess($username, $loginBranch)
    {
        $result = $this->db->where(['username' => $username, 'branch_id' => $loginBranch])
            ->get('patient_wallet_refund_permissions')->num_rows();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function refundPermissions()
    {
        $result = $this->db->select('username')
            ->where('branch_id', $this->session->userdata('login_branch'))
            ->get('patient_wallet_refund_permissions')->result();
        $boolen = false;
        $users = array_column($result, 'username');
        if ($result && in_array($this->session->userdata('email'), $users)) {
            $boolen = true;
        }

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $boolen;
    }

    function approvalList($branchId, $refundId = '')
    {

        $query = "SELECT pwr.*, registration.patient as patient_name,registration.uhid, users.name as requestBy, users.email as requestEmail, approvedUsers.name as approvedBy, approvedUsers.email as approvedEmail, 
            
        CASE WHEN pwr.status = 1 THEN 'Approved' WHEN pwr.status = 2 THEN 'Paid' WHEN pwr.status = 3 THEN 'Cancel' ELSE 'Request' END AS status ,

        CASE WHEN pwr.status = 1 THEN 'primary' WHEN pwr.status = 2 THEN 'success' WHEN pwr.status = 3 THEN 'danger' ELSE 'warning' END AS color 
        
        FROM patient_wallet_refund as pwr INNER JOIN registration ON registration.uhid = pwr.patient_id LEFT JOIN users ON users.id = pwr.request LEFT JOIN users as approvedUsers ON approvedUsers.id = pwr.approved WHERE pwr.branch_id = '{$branchId}' ";

        if ($refundId) {
            $query .= " and pwr.id = '{$refundId}'";
        }

        $query .= " order by pwr.id desc";

        $result = $this->db->query($query)->result();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function refundFromWallet($id, $status = 0)
    {
        $patientWalletRefund = $this->db->select('patient_wallet_id, refund_amount, remaning_amount')
            ->where('pwr.id', $id)
            ->join('patient_wallet', 'patient_wallet.id = pwr.patient_wallet_id')
            ->get('patient_wallet_refund as pwr')
            ->row();

        if (in_array($status, [2, 3])) {
            $operator = $status == 2 ? '-' : '+';
            if($status == 3){
                $this->db
                    ->set(
                        'remaning_amount',
                        "remaning_amount {$operator} " . (float) $patientWalletRefund->refund_amount,
                        false
                    );
                if($operator == '+'){
                    $this->db->set('status', 1, false);
                }
                $this->db->where('patient_wallet.id', $patientWalletRefund->patient_wallet_id)
                        ->update('patient_wallet');
            }
        }
        $this->db->where('id', $_POST['id'])->update('patient_wallet_refund',[
                'approved' => $this->session->userdata('id'),
                'status' => $_POST['status'],
                'remark' => $_POST['remark']??''
        ]);
    }

    function getWalletSlip($id)
    {
        $result =  $this->db->select('registration.patient as patient_name,registration.contact_number, registration.address, pwp.*,pwp.id as pwp_id,pw.id as pwid, pw.id,
                                    pw.payment_method, pw.expire,pw.created_at as pwcreatedat, pw.payment_image, pw.remaning_amount as pwrm, pw.patient_id, pw.status, pw.pending, dr.name as drName, branch.name as branchname, branch.address as branchaddress, branch.state as branchstate, branch.district as branchdistrict, branch.tehsil as branchtehsil, branch.area as brancharea, branch.firm_name , branch.gst_number, branch.state_code, 
                                    CASE 
                                        WHEN COUNT(pwInstall.id) > 0 THEN 
                                            JSON_ARRAYAGG(JSON_OBJECT(
                                                "receipt_no", pwInstall.id,    
                                                "deposit", pwInstall.deposit,
                                                "payment_medthod", pwInstall.payment_method,
                                                "payment_date", pwInstall.created_at,
                                                "remark", pwInstall.remark,
                                                "payment", pwInstall.payment,
                                                "transaction", pwInstall.transaction
                                            ))
                                        ELSE 
                                            JSON_ARRAY()
                                    END AS patient_wallet_installment, pw.staff_name, pw.staff_code, branch.branch_logo, balanceTable.orderAmount')
            ->where('pw.id', $id)
            ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('doctor as dr', 'dr.id = pw.doctor_id', 'left')
            ->join('registration', 'registration.uhid = pw.patient_id', 'inner')
            ->join('users', 'users.id = pw.user_id')
            ->join('branch', 'branch.id = users.branch_id', 'left')
            ->join('patient_wallet_installment as pwInstall', 'pwInstall.wallet_id = pw.id', 'left')
            ->join('(SELECT patient_wallet_invoices.patient_wallet_id, 
                    COALESCE(
                        SUM(
                            CASE 
                                WHEN patient_wallet_invoices.transaction = 0 THEN (before_discount_ammount) 
                                WHEN patient_wallet_invoices.transaction = 1 THEN -(before_discount_ammount) ELSE 0 END), 0) as orderAmount 
                                FROM patient_wallet_invoices  
                                GROUP BY patient_wallet_id) as balanceTable', 'balanceTable.patient_wallet_id = pw.id', 'left')
            ->order_by('pw.id', 'desc')
            ->get('patient_wallet as pw')->row_array();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }


    function isLimitExist($uhid, $selectedPackage)
    {

        $where = [
            'patient_id' => $uhid,
            'expire >=' => date('Y-m-d'),
            'patient_wallet.status' => 1,
            'remaning_amount >' => 0
        ];

        if ($selectedPackage) {
            $where = $where + ['patient_wallet.id' => decrypt($selectedPackage)];
        }

        $result = $this->db->select('discount,totalamount,remaning_amount,amount')
            ->where($where)
            ->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id', 'inner')
            ->get('patient_wallet')->row();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function isOrderDeleteOrCancel($where)
    {
        $result = $this->db->where($where)
            ->order_by('id', 'desc')
            ->get('patient_wallet_invoices')->result();
        $checkWalletRefund = array_filter($result, function ($invoice) {
            return $invoice->transaction == '1';
        });
        if ($result && empty($checkWalletRefund)) {
            foreach ($result as $value) {
                if (!$value->transaction) {
                    $insertInvoice = [
                        'user_id' => $this->session->userdata('id'),
                        'patient_id' => $where['patient_id'],
                        'patient_wallet_id' => $value->patient_wallet_id,
                        'order_id' => $where['order_id'],
                        'invoice_id' => $value->invoice_id,
                        'before_discount_ammount' => $value->before_discount_ammount,
                        'after_discount_amount' => $value->after_discount_amount,
                        'transaction' => 1,
                        'outstandingMethod' => $value->outstandingMethod,
                        'outstandingAmount' => $value->outstandingAmount
                    ];

                    $this->db->insert('patient_wallet_invoices', $insertInvoice);
                    $this->db->set('remaning_amount', 'remaning_amount + ' . ($value->after_discount_amount), false)
                        ->set('status', 1)
                        ->where('id', $value->patient_wallet_id)
                        ->update('patient_wallet');
                }
            }
        }

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
    }

    function getPatientPackageRemind()
    {
        $currentDate = date('Y-m-d');

        $result = $this->db->select('patient_wallet.id, patient_wallet.patient_id, patient_wallet.remaning_amount, 
                                    patient_wallet_invoices.walletAmount as totalInvoice, depositAmount, refund_amount, 
                                    patient_wallet.pending, patient_wallet.expire, registration.patient, registration.contact_number, patient_wallet_package.sanklp_type, patient_wallet.created_at')
            ->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id')
            ->join(
                "
                                (SELECT patient_wallet_id, 
                                    COALESCE(
                                        SUM(
                                            CASE WHEN patient_wallet_invoices.transaction = 0 
                                                THEN (after_discount_amount)
                                                WHEN patient_wallet_invoices.transaction = 1
                                                THEN  -(after_discount_amount)
                                                END
                                        )
                                    ) as walletAmount
                                    FROM patient_wallet_invoices GROUP BY patient_wallet_id
                                ) as patient_wallet_invoices",
                'patient_wallet_invoices.patient_wallet_id = patient_wallet.id',
                'left'
            )
            ->join('(SELECT SUM(deposit) as depositAmount, wallet_id FROM patient_wallet_installment  GROUP BY wallet_id) as pwInstall', 'pwInstall.wallet_id = patient_wallet.id', 'left')
            ->join('(SELECT SUM(refund_amount) as refund_amount, patient_wallet_id FROM patient_wallet_refund  GROUP BY patient_wallet_id) as pwRefund', 'pwRefund.patient_wallet_id = patient_wallet.id', 'left')
            ->join('registration', 'registration.uhid = patient_wallet.patient_id')
            ->where([
                'patient_wallet.expire > ' => $currentDate,
                'patient_wallet.remaning_amount >' => 0,
                'patient_wallet.status' => 1
            ])
            ->get('patient_wallet')
            ->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }


    function getIPDPatientPackageReport_count($params)
    {
        $result =  $this->db->select('registration.patient as patient_name, registration.contact_number,pwp.*,pwp.id as pwp_id,pw.id as pwid, 
        pw.payment_method, pw.expire, pw.payment_image, pw.pending, pw.remaning_amount as pwrm, pw.patient_id, pw.status, pwt.order_id, pwt.tracking_id, pwt.order_id, pw.created_at as pwcreated_at,
            doctor.name as dName, branch.name as bName,branch.branch_user, users.branch_id
        ');

        $result = $result->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('registration', 'registration.uhid = pw.patient_id', 'inner')
            ->join('doctor', 'doctor.id = pw.doctor_id', 'left')
            ->join('users', 'pw.user_id = users.id', 'inner')
            ->join('branch', 'branch.id = users.branch_id', 'inner')
            ->join('patient_wallet_transactions as pwt', 'pwt.patient_id = pw.package_id', 'left');

        if ($params['patient_wallet_type'] != 'all') {
            $result = $result->where('pw.patient_id', $params['uhid']);
        }

        if ($params['report_date'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate   = date('Y-m-d 23:59:59');
        } elseif ($params['report_date'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate   = date('Y-m-d 23:59:59', strtotime('-1 days'));
        } else {
            $startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
            $endDate   = date('Y-m-d 23:59:59', strtotime($params['end_date']));
        }

        if ($params['branch_id'] != 0) {
            $result = $result->where('registration.branch_id', $params['branch_id']);
        }
        $result = $result->where_in('pwp.sanklp_type', 'ipd');
        $this->db->limit(1);

        $result = $result->where("pw.created_at BETWEEN '{$startDate}' AND '{$endDate}'")
            ->order_by('pw.id', 'desc')
            ->get('patient_wallet as pw')->result();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getIPDPatientPackageReport($params)
    {
        $result =  $this->db->select('registration.patient as patient_name, registration.contact_number,pwp.*,pwp.id as pwp_id,pw.id as pwid, 
        pw.payment_method, pw.expire, pw.payment_image, pw.pending, pw.remaning_amount as pwrm, pw.patient_id, pw.status, pwt.order_id, pwt.tracking_id, pwt.order_id, pw.created_at as pwcreated_at,
            doctor.name as dName, branch.name as bName, branch.branch_name as new_branch_name, branch.branch_code_new as branch_code, branch.state as branch_state, branch.branch_user, users.branch_id
        ');

        $result = $result->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('registration', 'registration.uhid = pw.patient_id', 'inner')
            ->join('doctor', 'doctor.id = pw.doctor_id', 'left')
            ->join('users', 'pw.user_id = users.id', 'inner')
            ->join('branch', 'branch.id = users.branch_id', 'inner')
            ->join('patient_wallet_transactions as pwt', 'pwt.patient_id = pw.package_id', 'left');

        if ($params['patient_wallet_type'] != 'all') {
            $result = $result->where('pw.patient_id', $params['uhid']);
        }

        if ($params['report_date'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate   = date('Y-m-d 23:59:59');
        } elseif ($params['report_date'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate   = date('Y-m-d 23:59:59', strtotime('-1 days'));
        } else {
            $startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
            $endDate   = date('Y-m-d 23:59:59', strtotime($params['end_date']));
        }

        if ($params['branch_id'] != 0) {
            $result = $result->where('registration.branch_id', $params['branch_id']);
        }
        $result = $result->where_in('pwp.sanklp_type', 'ipd');
        $result = $result->where("pw.created_at BETWEEN '{$startDate}' AND '{$endDate}'")
            ->order_by('pw.id', 'desc')
            ->get('patient_wallet as pw')->result();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function patientName($uhid)
    {
        $result = $this->db->select('patient, contact_number')->where('uhid', $uhid)
            ->get('registration')->row();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function patientDetailByAgent($walletId)
    {

        $result = $this->db->select('pw.remaning_amount,pw.id as pwId, pw.pending,patient_wallet_package.amount,patient_wallet_package.discount,registration.*, doctor.id as doctorId, doctor.name as doctorName, patient_wallet_package.id as pwpId, patient_wallet_package.type as pwpType')
            ->where(['pw.id' => $walletId, 'pw.status' => 1])
            ->join('patient_wallet_package', 'patient_wallet_package.id = pw.package_id', 'inner')
            ->join('registration', 'registration.uhid = pw.patient_id', 'inner')
            ->join('doctor', 'doctor.id = registration.doctor_id', 'left')
            ->get('patient_wallet as pw')->row();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function lastPaymentInvoice()
    {
        $result = $this->db->select('patient_id,serial_no, payment_type, patient_type')
            ->order_by('id', 'desc')->limit(1)
            ->get('patient_invoices')->row();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function patientOrderDetail($id)
    {
        $result = $this->db->select('orders.*, branch.name as branchName')
            ->where('orders.id', $id)
            ->join('branch', 'branch.id = orders.branch_id', 'inner')
            ->get('orders')->row();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function patientLedgerReport_count($POST)
    {
        $startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
        if ($POST['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($POST['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        if (isset($POST['uhid']) && !empty($POST['uhid'])) {
            $startDate = date('Y-m-d 00:00:00', strtotime('2023-10-01'));
        }

        $result = $this->db->select('registration.patient, pwi.patient_id, branch.name as branchName, patient_wallet_package.amount, pw.remaning_amount, pwi.order_id, pwi.before_discount_ammount, pwi.after_discount_amount, (CASE WHEN pwi.transaction = 0 THEN "Debit" WHEN pwi.transaction = 1 THEN "Credit" END ) as transaction, pwi.outstandingAmount, pwi.created_at, pw.pending, users.name as addedBy, remainig_balance as before_current_order, pw.id as pwId, purchaseBranch.name as purchaseBranchName,orders.sell_type, orders.response_id, pw.payment_method, pw.transaction as pwTransaction, patient_wallet_package.sanklp_type');
        if (in_array('advance', $POST['reportName'])) {
            $result = $result->select('pwInstall.depositAmount');
        }
        $result = $result->join('patient_wallet as pw', 'pw.id = pwi.patient_wallet_id')
            ->join('patient_wallet_package', 'patient_wallet_package.id = pw.package_id')
            ->join('orders', 'orders.id = pwi.order_id', 'inner')
            ->join('users', 'users.id = pwi.user_id')
            ->join('branch', 'branch.id = users.branch_id', 'left')
            ->join('users as purchasePack', 'purchasePack.id = pw.user_id', 'left')
            ->join('branch as purchaseBranch', 'purchaseBranch.id = purchasePack.branch_id', 'left')
            ->join('registration', 'registration.uhid = pw.patient_id', 'left')
            ->join('(SELECT patient_wallet_invoices.patient_wallet_id,
                    (pwp.amount - pw.pending) - COALESCE(
                        SUM(
                            CASE 
                                WHEN patient_wallet_invoices.transaction = 0 THEN (after_discount_amount) 
                                WHEN patient_wallet_invoices.transaction = 1 THEN -(after_discount_amount) ELSE 0 END), 0) as remainig_balance 
                                FROM patient_wallet_invoices 
                                LEFT JOIN patient_wallet as pw ON pw.id = patient_wallet_invoices.patient_wallet_id LEFT JOIN patient_wallet_package as pwp ON pwp.id = pw.package_id WHERE (patient_wallet_invoices.created_at < "' . $startDate . '") 
                                GROUP BY patient_wallet_id ORDER BY patient_wallet_invoices.created_at ASC) as balanceTable', 'balanceTable.patient_wallet_id = pwi.patient_wallet_id', 'left');

        if (in_array('advance', $POST['reportName'])) {
            $result = $result->join('(SELECT SUM(deposit) as depositAmount, wallet_id FROM patient_wallet_installment  GROUP BY wallet_id) as pwInstall', 'pwInstall.wallet_id = pwi.patient_wallet_id', 'left');
        }

        if (!in_array($POST['branch_id'], [0])) {
            $result = $result->where('users.branch_id', $POST['branch_id']);
        }
        if (isset($POST['uhid']) && !empty($POST['uhid'])) {
            $result = $result->where('pwi.patient_id', $POST['uhid']);
        } else {
            $result = $result->group_start()
                ->where('pwi.created_at >=', $startDate)
                ->where('pwi.created_at <=', $endDate)
                ->group_end();
        }

        if (isset($POST['reportName'])) {
            $result = $result->where_in('patient_wallet_package.sanklp_type', $POST['reportName']);
        }

        $this->db->limit(1);

        $result = $result->order_by('pwi.created_at', 'ASC')
            ->get('patient_wallet_invoices as pwi')->result_array();


        //echo $this->db->last_query();die;

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $result;
    }

    function patientLedgerReport($POST)
    {
        $startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
        if ($POST['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($POST['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        if (isset($POST['uhid']) && !empty($POST['uhid'])) {
            $startDate = date('Y-m-d 00:00:00', strtotime('2023-10-01'));
        }

        $result = $this->db->select('registration.patient, pwi.patient_id, branch.name as branchName, patient_wallet_package.amount, pw.remaning_amount, pwi.order_id, pwi.before_discount_ammount, pwi.after_discount_amount, (CASE WHEN pwi.transaction = 0 THEN "Debit" WHEN pwi.transaction = 1 THEN "Credit" END ) as transaction, pwi.outstandingAmount, pwi.created_at, pw.pending, users.name as addedBy, remainig_balance as before_current_order, pw.id as pwId, purchaseBranch.name as purchaseBranchName,orders.sell_type, orders.response_id, pw.payment_method, pw.transaction as pwTransaction, patient_wallet_package.sanklp_type, pw.payment,registration.patient as patientName, registration.uhid as patientUhid');
        if (in_array('advance', $POST['reportName'])) {
            $result = $result->select('pwInstall.depositAmount');
        }
        $result = $result->join('patient_wallet as pw', 'pw.id = pwi.patient_wallet_id')
            ->join('patient_wallet_package', 'patient_wallet_package.id = pw.package_id')
            ->join('orders', 'orders.id = pwi.order_id', 'inner')
            ->join('users', 'users.id = pwi.user_id')
            ->join('branch', 'branch.id = users.branch_id', 'left')
            ->join('users as purchasePack', 'purchasePack.id = pw.user_id', 'left')
            ->join('branch as purchaseBranch', 'purchaseBranch.id = purchasePack.branch_id', 'left')
            ->join('registration', 'registration.uhid = pw.patient_id', 'left')
            ->join('(SELECT patient_wallet_invoices.patient_wallet_id,
                    (pwp.amount - pw.pending) - COALESCE(
                        SUM(
                            CASE 
                                WHEN patient_wallet_invoices.transaction = 0 THEN (after_discount_amount) 
                                WHEN patient_wallet_invoices.transaction = 1 THEN -(after_discount_amount) ELSE 0 END), 0) as remainig_balance 
                                FROM patient_wallet_invoices 
                                LEFT JOIN patient_wallet as pw ON pw.id = patient_wallet_invoices.patient_wallet_id LEFT JOIN patient_wallet_package as pwp ON pwp.id = pw.package_id WHERE (patient_wallet_invoices.created_at < "' . $startDate . '") 
                                GROUP BY patient_wallet_id ORDER BY patient_wallet_invoices.created_at ASC) as balanceTable', 'balanceTable.patient_wallet_id = pwi.patient_wallet_id', 'left');

        if (in_array('advance', $POST['reportName'])) {
            $result = $result->join('(SELECT SUM(deposit) as depositAmount, wallet_id FROM patient_wallet_installment  GROUP BY wallet_id) as pwInstall', 'pwInstall.wallet_id = pwi.patient_wallet_id', 'left');
        }

        if (!in_array($POST['branch_id'], [0])) {
            $result = $result->where('users.branch_id', $POST['branch_id']);
        }
        if (isset($POST['uhid']) && !empty($POST['uhid'])) {
            $result = $result->where('pwi.patient_id', $POST['uhid']);
        } else {
            $result = $result->group_start()
                ->where('pwi.created_at >=', $startDate)
                ->where('pwi.created_at <=', $endDate)
                ->group_end();
        }

        if (!isset($POST['reportName'])) {
            $POST['reportName'] = '';
        }
        if (in_array('advance', $POST['reportName'])) {
            $result = $result->where('patient_wallet_package.sanklp_type', 'advance');
        } else {
            $result = $result->where_not_in('patient_wallet_package.sanklp_type', ['mmb', 'advance', 'mmb-non']);
        }

        $result = $result->order_by('pwi.created_at', 'ASC')
            ->get('patient_wallet_invoices as pwi')
            ->result_array();
        //echo $this->db->last_query();die;
        //customlogFile($this->db->last_query(), 'logs/checkreport');

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }


    function depositInstallment($id)
    {
        $result = $this->db->select('patient_wallet.*,  patient_wallet_package.installment_number as totalInstallment, patient_wallet_package.installment as isInstallment, patient_wallet_package.amount, patient_wallet_package.sanklp_type, totalInstalmentPaid')
            ->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id', 'inner')
            ->join('(SELECT COUNT(id) as totalInstalmentPaid, wallet_id FROM patient_wallet_installment GROUP BY wallet_id) as pwi', 'pwi.wallet_id = patient_wallet.id', 'left')
            ->where('patient_wallet.id', $id)
            ->order_by('patient_wallet.id', 'DESC')
            ->get('patient_wallet')->row();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function checkAllPackages($POST)
    {
        $result = $this->db->select('isDiabetesPack , patient_wallet_package.id, patient_wallet_package.sanklp_type, patient_wallet.remaning_amount, patient_wallet.pending, patient_wallet.expire, patient_wallet.patient_id, patient_wallet.shortDeepLink, patient_wallet.created_at')
            ->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id')
            ->where(['status' => 1, 'patient_id' => $POST['patient_id']])
            ->get('patient_wallet')->result_array();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getMultiplePack($uhid)
    {
        $result = $this->db->select('patient_wallet.*, patient_wallet_package.type, patient_wallet_package.discount')
            ->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id')
            ->where(['patient_id' => $uhid, 'patient_wallet.status' => 1])
            ->get('patient_wallet')->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getPatientPackageDatatable($GET)
    {
        $params = [
            'request' => $GET,
            'select' => 'registration.patient_type, registration.patient as patient_name, pwp.*,pwp.id as pwp_id,pw.id as pwid, pw.id,
            pw.payment_method, pw.expire,pw.created_at as pwcreatedat, pw.payment_image, pw.remaning_amount as pwrm, pw.patient_id, pw.status, dr.name as drName, pw.pending, walletAmount, smit_payload, smit_status, users.name as userName, branch.name as branchName, pwp.sanklp_type, pw.isReaderReturn, totalPackageAmount, min, max, patient_wallet_refund.id as refundId',
            'from' => 'patient_wallet as pw',
            'where' => [
                'pw.patient_id =' => trim($GET['uhid'])
            ],
            'join' => [
                ['patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'LEFT'],
                ['doctor as dr', 'dr.id = pw.doctor_id', 'LEFT'],
                ['registration', 'registration.uhid = pw.patient_id', 'INNER'],
                ["(SELECT * FROM patient_wallet_refund where patient_id = '{$GET['uhid']}' GROUP BY patient_wallet_id) as patient_wallet_refund", 'patient_wallet_refund.patient_wallet_id = pw.id', 'LEFT'],
                ["(SELECT SUM(deposit) as totalPackageAmount, wallet_id FROM patient_wallet_installment where uhid = '{$GET['uhid']}' GROUP BY wallet_id ) as patient_wallet_installment", 'patient_wallet_installment.wallet_id = pw.id', 'LEFT'],
                [
                    " (SELECT patient_wallet_id, 
                    COALESCE(
                        SUM(
                            CASE WHEN patient_wallet_invoices.transaction = 0 
                                THEN (before_discount_ammount)
                                WHEN patient_wallet_invoices.transaction = 1
                                THEN  -(before_discount_ammount)
                                END
                        )
                    ) as walletAmount
                    FROM patient_wallet_invoices where patient_id = '{$GET['uhid']}' GROUP BY patient_wallet_id) as patient_wallet_invoices",
                    'patient_wallet_invoices.patient_wallet_id = pw.id',
                    'LEFT'
                ],
                ['users', 'users.id = pw.user_id', 'LEFT'],
                ['branch', 'users.branch_id = branch.id', 'LEFT'],
            ]
        ];

        return dataTablesInit($params);
    }

    function getPatientRefundDatatable($GET)
    {

        $params = [
            'request' => $GET,
            'select' => 'patient_wallet_refund.*, requestUser.name as requestName, approvedUser.name as approvedName',
            'from' => 'patient_wallet_refund',
            'where' => [
                'patient_id =' => trim($GET['uhid'])
            ],
            'join' => [
                ['users as requestUser', 'requestUser.id = patient_wallet_refund.request', 'LEFT'],
                ['users as approvedUser', 'approvedUser.id = patient_wallet_refund.approved', 'LEFT'],
            ]
        ];

        return dataTablesInit($params);
    }

    function getOrderListDatatable($GET)
    {
        $params = [
            'request' => $GET,
            'select' => 'patient_wallet_invoices.*, users.name, orders.sell_type',
            'from' => 'patient_wallet_invoices',
            'where' => [
                'patient_id =' => trim($GET['uhid'])
            ],
            'join' => [
                ['users', 'users.id = patient_wallet_invoices.user_id', 'LEFT'],
                ['orders', 'orders.id = patient_wallet_invoices.order_id', 'LEFT'],
            ]
        ];
        $result = dataTablesInit($params);



        $data = [];
        if ($result['data']) {
            foreach ($result['data'] as $value) {
                $data[$value->order_id]['parent'] = ['order_id' => $value->order_id, 'invoice_id' =>  $value->invoice_id, 'sell_type' => ucfirst($value->sell_type)];
                $data[$value->order_id]['child'][] = $value;
            }
        }

        $result['data'] = $data;
        return $result;
    }

    function madhumehPackExist($uhid)
    {

        $result = $this->db->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id', 'inner')
            ->where(['patient_id' => $uhid, 'patient_wallet_package.isDiabetesPack' => 1, 'patient_wallet.status' => 1])
            ->get('patient_wallet')->num_rows();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function getMadhuService($servicePro)
    {

        $serviceCode = array_map(function ($value) {
            return $value['prodcode'];
        }, $servicePro);

        $result = $this->db->where(['branch_id' => getBranch(), 'is_active' => 'Y'])
            ->where_in('prodcode', $serviceCode)
            ->get('services')->result();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function walletGetListing($session, $request)
    {
        $this->db->select('patient_wallet.id, patient_wallet.patient_id, patient_wallet.remaning_amount, patient_wallet.status, patient_wallet.expire, patient_wallet_package.type, users.name as addedBy, branch.name as branchName, registration.patient as patientName, patient_wallet_package.amount')
            ->from('patient_wallet')
            ->join('patient_wallet_package', 'patient_wallet_package.id=patient_wallet.package_id', 'LEFT')
            ->join('registration', 'registration.uhid=patient_wallet.patient_id', 'LEFT')
            ->join('users', 'users.id=patient_wallet.user_id', 'LEFT')
            ->join('branch', 'branch.id=users.branch_id', 'LEFT');

        if ($session['login_branch']  >  0) {
            $this->db->where('branch.id', getBranch());
        }

        if (!empty($request['columns'][1]['search']['value'])) {
            $this->db->where('branch.id', "{$request['columns'][1]['search']['value']}");
        }

        if (!empty($request['columns'][3]['search']['value'])) {
            $this->db->where('patient_wallet.patient_id LIKE', "{$request['columns'][3]['search']['value']}%");
        }
        if (!empty($request['columns'][4]['search']['value'])) {
            $this->db->where('patient_wallet_package.id', "{$request['columns'][4]['search']['value']}");
        }

        if (!empty($request['columns'][2]['search']['value'])) {
            $this->db->where('registration.patient LIKE', "%{$request['columns'][2]['search']['value']}%");
        }

        if (!empty($request['columns'][7]['search']['value'])) {
            $explodeDate = explode('__', $request['columns'][7]['search']['value']);
            $startDate = $explodeDate[0];
            $endDate = $explodeDate[1];
            $this->db->where('patient_wallet.created_at >=', date('Y-m-d 00:00:00', strtotime($startDate)))
                ->where('patient_wallet.created_at <=', date('Y-m-d 23:59:59', strtotime($endDate)));
        } else {
            $this->db->where('patient_wallet.created_at >=', date('Y-m-d 00:00:00', strtotime('-30 days')))
                ->where('patient_wallet.created_at <=', date('Y-m-d 23:59:59'));
        }
    }

    function walletCountRecord($session, $request)
    {
        $this->walletGetListing($session, $request);
        return $this->db->count_all_results();
    }

    function walletListing($session, $request)
    {
        $this->walletGetListing($session, $request);
        $query = $this->db->order_by('patient_wallet.created_at', 'desc')
            ->limit($request['length'], $request['start'])->get()->result();
        //echo $this->db->last_query();die;
        return $query;
    }

    function doctorsIncentives_count($POST)
    {
        //pre($POST);die;
        $startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
        if ($POST['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($POST['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        $this->db->select('doctor.id as doctorId, doctor.name, doctor.emp_id, branch.name as branchName , pw.pending, pw.id as walletId,
                            pwp.sanklp_type as sankalpType, pwp.type, pwp.id as pwpId, pwp.incentive, patient_wallet_refund.id as refundId, pw.created_at, pw.staff_name, pw.staff_code')->from('patient_wallet as pw');
        $this->db->join('doctor', 'doctor.id = pw.doctor_id', 'inner')
            ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('patient_wallet_refund', 'patient_wallet_refund.patient_wallet_id = pw.id', 'left')
            ->join('branch', 'branch.id = doctor.branch_id', 'inner');
        $this->db->group_start()
            ->where('pw.created_at >=', $startDate)
            ->where('pw.created_at <=', $endDate)
            ->group_end();
        $this->db->where_not_in('sanklp_type', ['ipd', 'mmb']);
        // $this->db->where('sanklp_type !=', 'ipd');
        // $this->db->where('sanklp_type !=', 'mmb');
        $query = $this->db->get();
        $this->db->limit(1);
        $result = $query->result();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $result;
    }

    function doctorsIncentives($POST)
    {
        //pre($POST);die;
        $startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
        if ($POST['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($POST['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        $this->db->select('doctor.id as doctorId, doctor.name, doctor.emp_id, branch.name as branchName, branch.branch_name as new_branch_name, branch.branch_code_new as branch_code, branch.state as branch_state, pw.pending, pw.id as walletId,
                            pwp.sanklp_type as sankalpType, pwp.type, pwp.id as pwpId, pwp.incentive, patient_wallet_refund.id as refundId, pw.created_at, pw.staff_name, pw.staff_code')->from('patient_wallet as pw');
        $this->db->join('doctor', 'doctor.id = pw.doctor_id', 'inner')
            ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('patient_wallet_refund', 'patient_wallet_refund.patient_wallet_id = pw.id', 'left')
            ->join('branch', 'branch.id = doctor.branch_id', 'inner');
        $this->db->group_start()
            ->where('pw.created_at >=', $startDate)
            ->where('pw.created_at <=', $endDate)
            ->group_end();
        $this->db->where_not_in('sanklp_type', ['ipd', 'mmb']);
        // $this->db->where('sanklp_type !=', 'ipd');
        // $this->db->where('sanklp_type !=', 'mmb');
        $query = $this->db->get();
        $result = $query->result();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $result;
    }

    function IPDdoctorsIncentives_count($POST)
    {
        //pre($POST);die;
        $startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
        if ($POST['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($POST['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        $this->db->select('doctor.id as doctorId, doctor.name, doctor.emp_id, branch.name as branchName , pw.pending, pw.id as walletId,
                            pwp.sanklp_type as sankalpType, pwp.type, pwp.id as pwpId, pwp.incentive, patient_wallet_refund.id as refundId, pw.created_at, pw.staff_name, pw.staff_code')->from('patient_wallet as pw');
        $this->db->join('doctor', 'doctor.id = pw.doctor_id', 'inner')
            ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('patient_wallet_refund', 'patient_wallet_refund.patient_wallet_id = pw.id', 'left')
            ->join('branch', 'branch.id = doctor.branch_id', 'inner');
        $this->db->group_start()
            ->where('pw.created_at >=', $startDate)
            ->where('pw.created_at <=', $endDate)
            ->group_end();
        $this->db->where('sanklp_type !=', 'opd');
        $this->db->limit(1);
        $query = $this->db->get();
        $result = $query->result();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $result;
    }

    function IPDdoctorsIncentives($POST)
    {
        //pre($POST);die;
        $startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
        if ($POST['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($POST['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        $this->db->select('doctor.id as doctorId, doctor.name, doctor.emp_id, branch.name as branchName, branch.branch_name as new_branch_name, branch.branch_code_new as branch_code, branch.state as branch_state, pw.pending, pw.id as walletId,
                            pwp.sanklp_type as sankalpType, pwp.type, pwp.id as pwpId, pwp.incentive, patient_wallet_refund.id as refundId, pw.created_at, pw.staff_name, pw.staff_code')->from('patient_wallet as pw');
        $this->db->join('doctor', 'doctor.id = pw.doctor_id', 'inner')
            ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('patient_wallet_refund', 'patient_wallet_refund.patient_wallet_id = pw.id', 'left')
            ->join('branch', 'branch.id = doctor.branch_id', 'inner');
        $this->db->group_start()
            ->where('pw.created_at >=', $startDate)
            ->where('pw.created_at <=', $endDate)
            ->group_end();
        $this->db->where('sanklp_type !=', 'opd');
        $query = $this->db->get();
        $result = $query->result();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $result;
    }

    function closing_count($POST)
    {
        //pre($POST);die;
        $startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
        if ($POST['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($POST['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }



        $this->db->select('pw.patient_id, pw.created_at as start_date, pw.remark, installment.created_at as end_date, pwp.amount, pwp.type, registration.patient, registration.contact_number, doctor.name as dname, doctor.emp_id, pw.remaning_amount, pwp.sanklp_type, pw.staff_name, pw.staff_code')->from('patient_wallet as pw')
            ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('doctor', 'doctor.id = pw.doctor_id', 'left')
            ->join('registration', 'registration.uhid = pw.patient_id', 'inner')
            ->join(
                '(SELECT wallet_id, MAX(id) as lastId, MAX(created_at) as created_at 
         FROM patient_wallet_installment 
         GROUP BY wallet_id) as installment',
                'installment.wallet_id = pw.id',
                'left'
            )
            ->where(['pw.pending' => 0])
            ->where("NOT EXISTS (SELECT 1 FROM patient_wallet_refund WHERE patient_wallet_refund.patient_wallet_id = pw.id)", null, false);
        if (in_array(_allSession('id'), [703])) {
            $this->db->where('pwp.sanklp_type', 'ipd');
        }
        $this->db->group_start()
            ->where('installment.created_at >=', $startDate)
            ->where('installment.created_at <=', $endDate)
            ->group_end();
        $query = $this->db->get();
        $this->db->limit(1);
        $result = $query->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function closing($POST)
    {
        //pre($POST);die;
        $startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
        if ($POST['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($POST['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }
        $this->db->select('pw.patient_id, pw.created_at as start_date, pw.remark, installment.created_at as end_date, pwp.amount, pwp.type, registration.patient, registration.contact_number, doctor.name as dname, doctor.emp_id, pw.remaning_amount, pwp.sanklp_type, pw.staff_name, pw.staff_code, pw.user_id, branch.name as branch_name')->from('patient_wallet as pw')
            ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('users as user', 'user.id = pw.user_id', 'inner')
            ->join('branch as branch', 'user.branch_id = branch.id', 'inner')
            ->join('doctor', 'doctor.id = pw.doctor_id', 'left')
            ->join('registration', 'registration.uhid = pw.patient_id', 'inner')
            ->join(
                '(SELECT wallet_id, MAX(id) as lastId, MAX(created_at) as created_at
         FROM patient_wallet_installment
         GROUP BY wallet_id) as installment',
                'installment.wallet_id = pw.id',
                'left'
            )
            ->where(['pw.pending' => 0])
            ->where("NOT EXISTS (SELECT 1 FROM patient_wallet_refund WHERE patient_wallet_refund.patient_wallet_id = pw.id)", null, false);
        if (in_array(_allSession('id'), [703])) {
            $this->db->where('pwp.sanklp_type', 'ipd');
        }
        $this->db->group_start()
            ->where('installment.created_at >=', $startDate)
            ->where('installment.created_at <=', $endDate)
            ->group_end();
        $query = $this->db->get();
        $result = $query->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function wallet_payment_deposit($POST, $count = false)
    {

        $startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
        if ($POST['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($POST['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        $this->db->select('pwi.*, branch.name as branchName, branch.branch_name as new_branch_name, branch.branch_code_new as branch_code, branch.state as branch_state, users.name as added_by, registration.patient as patientName, patient_wallet_package.type as pwpName')->from('patient_wallet_installment as pwi');
        $this->db->join('branch', 'branch.id = pwi.branch_id', 'inner');
        $this->db->join('users', 'users.id = pwi.added_by', 'inner');
        $this->db->join('registration', 'registration.uhid = pwi.uhid', 'inner');
        $this->db->join('patient_wallet', 'patient_wallet.id = pwi.wallet_id', 'inner');
        $this->db->join('patient_wallet_package', 'patient_wallet_package.id = patient_wallet.package_id', 'inner');
        $this->db->group_start()
            ->where('pwi.created_at >=', $startDate)
            ->where('pwi.created_at <=', $endDate)
            ->group_end();
        if (!in_array($POST['role_id'], [1, 17])) {
            $this->db->where('pwi.branch_id', $POST['branch_id']);
        }
        $query = $this->db->get();
        if ($count) {
            $result = $query->num_rows();
        } else {
            $result = $query->result();
        }

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function wallet_advance_report($POST, $count = false)
    {

        $startDate = date('Y-m-d 00:00:00', strtotime($POST['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($POST['end_date']));
        if ($POST['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($POST['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        $this->db->select('
            pw.id AS walletId,
            registration.patient,
            branch.name AS branchName,
            branch.branch_name as new_branch_name,
            branch.branch_code_new as branch_code,
            branch.state as branch_state,
            registration.uhid,
            patient_wallet_package.type AS packageName,
            patient_wallet_package.amount AS packageAmount,
            pwins.deposit AS Deposit,
            patient_wallet_installment.totalDeposit,
            pw.remaning_amount,
            patient_wallet_invoices.totalOrder,
            pwins.created_at as DepositDate,
            pwins.payment_method,
            pwins.transaction,
            pwins.payment,
            pw.created_at AS walletCreated,
            patient_wallet_refund.status AS refundStatus,
            patient_wallet_refund.refund_amount AS Refund_Wallet_Amount,
            patient_wallet_refund.created_at AS Refund_Amount_Date
        ')
            ->from('patient_wallet_installment as pwins');
        $this->db->join("(SELECT sum(deposit) as totalDeposit, wallet_id FROM patient_wallet_installment GROUP BY wallet_id ) as patient_wallet_installment", "patient_wallet_installment.wallet_id = pwins.wallet_id", 'left');
        $this->db->join('registration',  'registration.uhid = pwins.uhid', 'inner')
            ->join(
                "(SELECT patient_wallet_id, 
                        COALESCE(
                            SUM(
                                CASE WHEN patient_wallet_invoices.transaction = 0 
                                    THEN (after_discount_amount)
                                    WHEN patient_wallet_invoices.transaction = 1
                                    THEN  -(after_discount_amount)
                                    END
                            )
                        ) as totalOrder
                        FROM patient_wallet_invoices GROUP BY patient_wallet_id) as patient_wallet_invoices",
                'patient_wallet_invoices.patient_wallet_id = pwins.wallet_id',
                'left'
            );

        $this->db->join("(SELECT status, refund_amount, created_at, patient_wallet_id FROM patient_wallet_refund GROUP BY patient_wallet_id) as patient_wallet_refund", "patient_wallet_refund.patient_wallet_id = pwins.wallet_id", 'left');
        $this->db->join('branch',  'pwins.branch_id = branch.id', 'inner')
            ->join('patient_wallet as pw', 'pw.id = pwins.wallet_id')
            ->join('patient_wallet_package',  'patient_wallet_package.id = pw.package_id', 'inner');

        $this->db->group_start();
        $this->db->where('pwins.created_at >=', $startDate);
        $this->db->where('pwins.created_at <=', $endDate);
        $this->db->group_end();
        if ($POST['branch_id']) {
            $this->db->where('branch.id', $POST['branch_id']);
        }
        //$this->db->where('pw.remaning_amount >', 0);
        if ($count) {
            $result = $this->db->count_all_results();
        } else {
            $query = $this->db->order_by('pwins.created_at', 'ASC')->get();
            $result = $query->result_array();
        }

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }
    function getWalletSlipSinglePayment($id)
    {
        $result =  $this->db->select('registration.patient as patient_name,registration.contact_number, registration.address, pwp.*,pwp.id as pwp_id,pw.id as pwid,pwInstall.id as pwInstallId, pw.id, pwInstall.payment, pwInstall.created_at trans_data,
                                    pw.payment_method, pw.expire,pw.created_at as pwcreatedat, pw.payment_image, pw.remaning_amount as pwrm, pw.patient_id, pw.status, pw.pending, dr.name as drName, branch.name as branchname, branch.address as branchaddress, branch.state as branchstate, branch.district as branchdistrict, branch.tehsil as branchtehsil, branch.area as brancharea, branch.firm_name , branch.gst_number, branch.state_code, 
                                    CASE 
                                        WHEN COUNT(pwInstall.id) > 0 THEN 
                                            JSON_ARRAYAGG(JSON_OBJECT(
                                                "deposit", pwInstall.deposit,
                                                "payment_medthod", pwInstall.payment_method,
                                                "payment_date", pwInstall.created_at,
                                                "remark", pwInstall.remark,
                                                "transaction_id", pwInstall.transaction
                                            ))
                                        ELSE 
                                            JSON_ARRAY()
                                    END AS patient_wallet_installment, pw.staff_name, pw.staff_code, branch.branch_logo, balanceTable.orderAmount')
            //->where('pw.id',$id)
            ->join('patient_wallet_package as pwp', 'pwp.id = pw.package_id', 'inner')
            ->join('doctor as dr', 'dr.id = pw.doctor_id', 'left')
            ->join('registration', 'registration.uhid = pw.patient_id', 'inner')
            ->join('users', 'users.id = pw.user_id')
            ->join('branch', 'branch.id = users.branch_id', 'left')
            ->join('patient_wallet_installment as pwInstall', 'pwInstall.wallet_id = pw.id', 'left')
            ->join('(SELECT patient_wallet_invoices.patient_wallet_id, 
                    COALESCE(
                        SUM(
                            CASE 
                                WHEN patient_wallet_invoices.transaction = 0 THEN (before_discount_ammount) 
                                WHEN patient_wallet_invoices.transaction = 1 THEN -(before_discount_ammount) ELSE 0 END), 0) as orderAmount 
                                FROM patient_wallet_invoices  
                                GROUP BY patient_wallet_id) as balanceTable', 'balanceTable.patient_wallet_id = pw.id', 'left')
            ->where('pwInstall.id', $id)
            ->order_by('pw.id', 'desc')
            ->get('patient_wallet as pw')->row_array();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }
    function getPatientPackageReport_updated_count($params)
    {
        $startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
        $endDate = date('Y-m-d 23:59:59', strtotime($params['end_date']));
        if ($params['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($params['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        $sql = "
    SELECT COUNT(*) as total_count
    FROM (
        SELECT 
            pwi.id as transaction_id,
            pwi.created_at as transaction_date
        FROM patient_wallet_installment pwi
        INNER JOIN patient_wallet pw ON pw.id = pwi.wallet_id
        INNER JOIN patient_wallet_package pwp ON pwp.id = pw.package_id
        WHERE pwp.sanklp_type = 'advance'
            AND pwi.created_at BETWEEN '{$startDate}' AND '{$endDate}'
            " . (!empty($params['uhid']) ? " AND pw.patient_id = '{$params['uhid']}'" : "") . "
            " . ($params['branch_id'] != 0 && isset($params['user_id']) && $params['user_id'] != 703 ? " AND EXISTS (SELECT 1 FROM users u WHERE u.id = pw.user_id AND u.branch_id = {$params['branch_id']})" : "") . "
        
        UNION ALL
        SELECT 
            pwi.id as transaction_id,
            pwi.created_at as transaction_date
        FROM patient_wallet_invoices pwi
        INNER JOIN patient_wallet pw ON pw.id = pwi.patient_wallet_id
        INNER JOIN patient_wallet_package pwp ON pwp.id = pw.package_id
        INNER JOIN orders o ON o.id = pwi.order_id
        WHERE pwp.sanklp_type = 'advance'
            AND pwi.created_at BETWEEN '{$startDate}' AND '{$endDate}'
            AND o.payment_method = 'wallet'
            " . (!empty($params['uhid']) ? " AND pw.patient_id = '{$params['uhid']}'" : "") . "
            " . ($params['branch_id'] != 0 && isset($params['user_id']) && $params['user_id'] != 703 ? " AND EXISTS (SELECT 1 FROM users u WHERE u.id = pw.user_id AND u.branch_id = {$params['branch_id']})" : "") . "
        
        UNION ALL
        SELECT 
            pwr.id as transaction_id,
            pwr.created_at as transaction_date
        FROM patient_wallet_refund pwr
        INNER JOIN patient_wallet pw ON pw.id = pwr.patient_wallet_id
        INNER JOIN patient_wallet_package pwp ON pwp.id = pw.package_id
        WHERE pwp.sanklp_type = 'advance'
            AND pwr.created_at BETWEEN '{$startDate}' AND '{$endDate}'
            " . (!empty($params['uhid']) ? " AND pw.patient_id = '{$params['uhid']}'" : "") . "
            " . ($params['branch_id'] != 0 && isset($params['user_id']) && $params['user_id'] != 703 ? " AND EXISTS (SELECT 1 FROM users u WHERE u.id = pw.user_id AND u.branch_id = {$params['branch_id']})" : "") . "
    ) AS all_transactions
    ";

        $query = $this->db->query($sql);
        $result = $query->row();

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            log_message('error', 'Database error in getPatientPackageReport_updated_count: ' . $db_error['message']);
            return 0;
        }

        return $result->total_count ?? 0;
    }
   
    function getPatientPackageReportUpdated($params)
    {
        $startDate = date('Y-m-d 00:00:00', strtotime($params['start_date']));
        $endDate   = date('Y-m-d 23:59:59', strtotime($params['end_date']));

        if ($params['date_range'] == 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate   = date('Y-m-d 23:59:59');
        } elseif ($params['date_range'] == 'yesterday') {
            $startDate = date('Y-m-d 00:00:00', strtotime('-1 days'));
            $endDate   = date('Y-m-d 23:59:59', strtotime('-1 days'));
        }

        $sql = "
        SELECT 
            t.*,
            (@running_balance := CASE 
                WHEN @prev_patient = t.patient_uhid THEN 
                    @running_balance + 
                    CASE 
                        WHEN t.transaction_type = 'INSTALLMENT' THEN t.paid_amount
                        WHEN t.transaction_type = 'PURCHASE' THEN -t.order_price
                        WHEN t.transaction_type = 'CANCELLED_ORDER' THEN t.order_price
                        WHEN t.transaction_type = 'REFUND' THEN t.refund_amount
                        ELSE 0
                    END
                ELSE 
                    t.opening_balance + 
                    CASE 
                        WHEN t.transaction_type = 'INSTALLMENT' THEN t.paid_amount
                        WHEN t.transaction_type = 'PURCHASE' THEN -t.order_price
                        WHEN t.transaction_type = 'CANCELLED_ORDER' THEN t.order_price
                        WHEN t.transaction_type = 'REFUND' THEN t.refund_amount
                        ELSE 0
                    END
            END) AS remaining_amount,
            @running_balance AS month_end_remaining,
            @prev_patient := t.patient_uhid AS patient_placeholder
        FROM (

            SELECT 
                all_tx.*,
                (
                    (
                        SELECT COALESCE(SUM(pwi.deposit),0)
                        FROM patient_wallet_installment pwi
                        INNER JOIN patient_wallet pw ON pw.id = pwi.wallet_id
                        WHERE pw.patient_id = all_tx.patient_uhid
                        AND pwi.created_at < '{$startDate}'
                    )
                    -
                    (
                        SELECT COALESCE(SUM(inv.after_discount_amount),0)
                        FROM patient_wallet_invoices inv
                        INNER JOIN patient_wallet pw ON pw.id = inv.patient_wallet_id
                        WHERE pw.patient_id = all_tx.patient_uhid
                        AND inv.created_at < '{$startDate}'
                    )
                    +
                    (
                        SELECT COALESCE(SUM(pwr.refund_amount),0)
                        FROM patient_wallet_refund pwr
                        INNER JOIN patient_wallet pw ON pw.id = pwr.patient_wallet_id
                        WHERE pw.patient_id = all_tx.patient_uhid
                        AND pwr.created_at < '{$startDate}'
                    )
                ) AS opening_balance

            FROM (
                -- Installment/Refill Entries
                SELECT 
                    r.patient AS patient_name,
                    r.uhid AS patient_uhid,
                    b.branch_user AS branch_user,
                    b.name AS wallet_refill_branch,
                    NULL AS purchase_medicine_branch,
                    pwi.deposit AS paid_amount,
                    0 AS order_price,
                    NULL AS goods_services,
                    pwi.created_at AS transaction_date,
                    pw.expire AS expire_date,
                    pw.status,
                    'NO' AS refund_status,
                    NULL AS refund_reason,
                    0 AS refund_amount,
                    'INSTALLMENT' AS transaction_type,
                    NULL AS order_id,
                    NULL AS delivery_status,
                    0 AS is_cancelled
                FROM patient_wallet_installment pwi
                INNER JOIN patient_wallet pw ON pw.id = pwi.wallet_id
                INNER JOIN patient_wallet_package pwp ON pwp.id = pw.package_id
                INNER JOIN registration r ON r.uhid = pw.patient_id
                LEFT JOIN users u ON pw.user_id = u.id
                LEFT JOIN branch b ON b.id = u.branch_id 
                WHERE pwp.sanklp_type = 'advance'
                AND pwi.created_at BETWEEN '{$startDate}' AND '{$endDate}'
                " . (!empty($params['uhid']) ? " AND pw.patient_id = '{$params['uhid']}'" : "") . "
                " . ($params['branch_id'] != 0 && isset($params['user_id']) && $params['user_id'] != 703 ? " AND u.branch_id = {$params['branch_id']}" : "") . "
                
                UNION ALL

                -- Purchase Entries
                SELECT 
                    r.patient,
                    r.uhid,
                    b.branch_user AS branch_user, 
                    NULL AS wallet_refill_branch,
                    ob.name AS purchase_medicine_branch,
                    0 AS paid_amount,
                    inv.after_discount_amount AS order_price,
                    CASE 
                        WHEN o.sell_type = 'product' THEN 'P'
                        WHEN o.sell_type = 'service' THEN 'S'
                        WHEN o.sell_type IS NOT NULL AND o.sell_type != '' THEN o.sell_type
                        ELSE NULL
                    END AS goods_services,
                    inv.created_at AS transaction_date,
                    pw.expire,
                    pw.status,
                    'NO' AS refund_status,
                    NULL AS refund_reason,
                    0 AS refund_amount,
                    CASE 
                        WHEN o.delivery_status = 'cancelled' THEN 'CANCELLED_ORDER'
                        ELSE 'PURCHASE'
                    END AS transaction_type,
                    o.id AS order_id,
                    o.delivery_status,
                    CASE WHEN o.delivery_status = 'cancelled' THEN 1 ELSE 0 END AS is_cancelled
                FROM patient_wallet_invoices inv
                INNER JOIN patient_wallet pw ON pw.id = inv.patient_wallet_id
                INNER JOIN patient_wallet_package pwp ON pwp.id = pw.package_id
                INNER JOIN orders o ON o.id = inv.order_id
                INNER JOIN registration r ON r.uhid = pw.patient_id
                LEFT JOIN users u ON pw.user_id = u.id
                LEFT JOIN branch b ON b.id = u.branch_id  -- Join branch to get branch_user
                LEFT JOIN branch ob ON ob.id = o.branch_id
                WHERE pwp.sanklp_type = 'advance'
                AND inv.created_at BETWEEN '{$startDate}' AND '{$endDate}'
                AND o.payment_method = 'wallet'
                AND o.delivery_status IN ('delivered', 'new', 'pending')
                " . (!empty($params['uhid']) ? " AND pw.patient_id = '{$params['uhid']}'" : "") . "
                " . ($params['branch_id'] != 0 && isset($params['user_id']) && $params['user_id'] != 703 ? " AND u.branch_id = {$params['branch_id']}" : "") . "

                UNION ALL

                -- Refund Entries
                SELECT 
                    r.patient,
                    r.uhid,
                    NULL AS branch_user,
                    NULL AS wallet_refill_branch,
                    NULL AS purchase_medicine_branch,
                    0 AS paid_amount,
                    0 AS order_price,
                    NULL AS goods_services,
                    pwr.created_at AS transaction_date,
                    pw.expire,
                    pw.status,
                    CASE 
                        WHEN pwr.status = 0 THEN 'REQUEST SEND' 
                        WHEN pwr.status = 1 THEN 'APPROVED'
                        WHEN pwr.status = 2 THEN 'REFUNDED'
                        ELSE 'N/A'
                    END AS refund_status,
                    pwr.reason AS refund_reason,
                    pwr.refund_amount,
                    'REFUND' AS transaction_type,
                    NULL AS order_id,
                    NULL AS delivery_status,
                    0 AS is_cancelled
                FROM patient_wallet_refund pwr
                INNER JOIN patient_wallet pw ON pw.id = pwr.patient_wallet_id
                INNER JOIN patient_wallet_package pwp ON pwp.id = pw.package_id
                INNER JOIN registration r ON r.uhid = pw.patient_id
                LEFT JOIN users u ON pw.user_id = u.id
                LEFT JOIN branch b ON b.id = u.branch_id 
                WHERE pwp.sanklp_type = 'advance'
                AND pwr.created_at BETWEEN '{$startDate}' AND '{$endDate}'
                " . (!empty($params['uhid']) ? " AND pw.patient_id = '{$params['uhid']}'" : "") . "
                " . ($params['branch_id'] != 0 && isset($params['user_id']) && $params['user_id'] != 703 ? " AND u.branch_id = {$params['branch_id']}" : "") . "

            ) all_tx

        ) t
        CROSS JOIN (SELECT @running_balance := 0, @prev_patient := '') AS vars
        ORDER BY t.patient_uhid, t.transaction_date ASC
        ";
        $result = $this->db->query($sql)->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }
        return $result;
    }

    function releaseAmountList($data){
        $return = $this->db->select('users.name as addedBy, branch.name as branchName, patient_wallet_panel.*')
                    ->join('users', 'users.id = patient_wallet_panel.added_by', 'inner')
                    ->join('branch', 'branch.id = patient_wallet_panel.branch_id', 'inner')
                    ->where('wallet_id', $data['wallet_id'])
                    ->get('patient_wallet_panel')
                    ->result();
        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            echo 'Database error! Error Code [' . $db_error['code'] . '] Error: ' . $db_error['message'];
            exit;
        }

        return $return;

    }

}
