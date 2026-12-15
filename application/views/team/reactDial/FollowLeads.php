<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hiims</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Quicksand:wght@300..700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Source+Sans+3:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/primereact/resources/themes/saga-blue/theme.css" />
    <link rel="stylesheet" href="https://unpkg.com/primereact/resources/primereact.min.css" />
    <link rel="stylesheet" href="https://unpkg.com/primeicons/primeicons.css" />

    <script src="https://unpkg.com/react@18/umd/react.production.min.js" crossorigin></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js" crossorigin></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

     <!-- React Hook Form -->
    <script src="https://cdn.jsdelivr.net/npm/react-hook-form@7.53.2/dist/index.umd.min.js"></script>

    
    <script src="https://unpkg.com/react-transition-group@4.4.5/dist/react-transition-group.js"></script>
    <script src="https://unpkg.com/primereact/primereact.all.min.js"></script>

    <!-- React-Select CDN -->
  <!-- <script src="https://unpkg.com/react-select/dist/react-select.min.js"></script>
  <link rel="stylesheet" href="https://unpkg.com/react-select/dist/react-select.min.css" /> -->
  <style>
    
    body{
        font-family: "Quicksand", sans-serif;
        font-optical-sizing: auto;
        font-weight: 400;
        font-style: normal;
    }

    label{
        font-family: "Quicksand", sans-serif;
        font-optical-sizing: auto;
        font-weight: 400;
        font-style: normal;
        margin-bottom: 0;
        margin-top: 10px;
        font-size: 14px;
    }
    select {
        font-size: 13px !important;
        font-weight: 400 !important;
        font-family: "Quicksand";
    }
    th {
        padding: 3px;
        font-size: 14px;
        font-weight: 500;
        font-family: "Quicksand";
    }
    td {
        font-size: 14px;
        font-weight: 400;
        font-family: "Quicksand";
    }
    .p-inputnumber.p-component.p-inputwrapper{
        width: 100%;
    }
    .p-button-label{
        font-size: 13px;
        font-weight: 900;
    }

    .p-inputnumber.p-component.p-inputwrapper, .p-inputgroup-addon {
      height: 30px !important;
    }

    .p-inputgroup-addon{
        padding: 0;

    }

    .p-inputgroup-addon select{
        height: 30px;
        
    }

    .p-inputtext.p-component {
       height: 30px;
       width: 100%;
    }

    select {
        height: 30px !important;
        width: 100% !important;
    }

    .p-inputtextarea.p-inputtext.p-component { 
        height: 100% !important;
    }

    .p-button.p-component.p-button-raised {
       padding: 7px 20px;
    }

    .p-dropdown.p-component.p-inputwrapper {
        height: 30px;
        width: 100%;
    }

    .p-dropdown-label.p-inputtext{
        padding-top: 0px;
        padding-left: 0px;
        padding-left: 11px;
        padding-top: 2px;
        font-size: 15px;
        font-weight: 400;
    }

    a {
        color: #000;
        text-decoration: none;
        background-color: transparent;
        font-size: 13px;
        font-weight: 400;
        font-family: "Quicksand";
    }

    .row{
        margin: 0 !important;
    }

    .caller_details {
        display: flex;
        padding: 10px;
        box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
    }


    .caller_image {
        width: 40px;
        background: rgba(255, 242, 226, 0.7);
        border: solid #cc8925;
        color: #cc8925;
        height: 40px;
        text-align: center;
        line-height: 36px;
        border-radius: 100%;
        font-size: 18px;
        font-weight: 600;
        font-family: "Quicksand";
    }

    .caller_info {
        width: 66%;
        padding-left: 50px;
        font-size: 14px;
        font-family: "Quicksand";
        font-weight: 600;
    }

    .caller-container {
        max-height: 300px;
        overflow-y: auto;
    }

    .formSubmition::after {
        position: absolute;
        background: #8e8e8e;
        height: auto;
        width: 100%;
        opacity: .4;
        height: 100%;
        content: '';
        top: 0;
        left: 0;
    }

    /* HTML: <div class="loader"></div> */
    /* HTML: <div class="loader"></div> */
    .loader {
        --w:10ch;
        font-weight: bold;
        font-family: monospace;
        font-size: 30px;
        letter-spacing: var(--w);
        width:var(--w);
        overflow: hidden;
        white-space: nowrap;
        text-shadow: 
            calc(-1*var(--w)) 0, 
            calc(-2*var(--w)) 0, 
            calc(-3*var(--w)) 0, 
            calc(-4*var(--w)) 0,
            calc(-5*var(--w)) 0, 
            calc(-6*var(--w)) 0, 
            calc(-7*var(--w)) 0, 
            calc(-8*var(--w)) 0, 
            calc(-9*var(--w)) 0;
            animation: l16 2s infinite;
            position: absolute;
            z-index: 1;
            top: 50%;
            left: 42%;
    }
    .loader:before {
    content:"Loading...";
    }
    @keyframes l16 {
    20% {text-shadow: 
        calc(-1*var(--w)) 0, 
        calc(-2*var(--w)) 0 red, 
        calc(-3*var(--w)) 0, 
        calc(-4*var(--w)) 0 #ffa516,
        calc(-5*var(--w)) 0 #63fff4, 
        calc(-6*var(--w)) 0, 
        calc(-7*var(--w)) 0, 
        calc(-8*var(--w)) 0 green, 
        calc(-9*var(--w)) 0;}
    40% {text-shadow: 
        calc(-1*var(--w)) 0, 
        calc(-2*var(--w)) 0 red, 
        calc(-3*var(--w)) 0 #e945e9, 
        calc(-4*var(--w)) 0,
        calc(-5*var(--w)) 0 green, 
        calc(-6*var(--w)) 0 orange, 
        calc(-7*var(--w)) 0, 
        calc(-8*var(--w)) 0 green, 
        calc(-9*var(--w)) 0;}
    60% {text-shadow: 
        calc(-1*var(--w)) 0 lightblue, 
        calc(-2*var(--w)) 0, 
        calc(-3*var(--w)) 0 #e945e9, 
        calc(-4*var(--w)) 0,
        calc(-5*var(--w)) 0 green, 
        calc(-6*var(--w)) 0, 
        calc(-7*var(--w)) 0 yellow, 
        calc(-8*var(--w)) 0 #ffa516, 
        calc(-9*var(--w)) 0 red;}
    80% {text-shadow: 
        calc(-1*var(--w)) 0 lightblue, 
        calc(-2*var(--w)) 0 yellow, 
        calc(-3*var(--w)) 0 #63fff4, 
        calc(-4*var(--w)) 0 #ffa516,
        calc(-5*var(--w)) 0 red, 
        calc(-6*var(--w)) 0, 
        calc(-7*var(--w)) 0 grey, 
        calc(-8*var(--w)) 0 #63fff4, 
        calc(-9*var(--w)) 0 ;}
    }
    .cursor-pointer{
        cursor: pointer;
    }

    .row-delivered {
        background: rgba(228, 248, 240, 0.7);
        color: #1ea97c;
        font-weight: 900;
    }

    .row-delivered td {
        font-size: 14px;
        font-family: "Quicksand";
        font-weight: 600;
    }

  </style>

</head>
<body>
  <div id="root"></div>
  <?php 
    $dialerSrc = null;
    if(isset(_allSession()['dailerLogin']) && !empty(_allSession()['dailerLogin']) ){ 
        $dailDetails = json_decode(_allSession()['dailerLogin']);
        if( isset($dailDetails->data->intalk_iframe_url) ){
            $dialerSrc = $dailDetails->data->intalk_iframe_url;
        }
    }

  ?>
  <script type="text/babel">
    window.onload = function(){

        
        const { useState, useEffect, useRef, useContext } = React;
        const { useForm, Controller } = ReactHookForm;
        
        const {InputNumber, Button, Dropdown, InputText, Checkbox, InputTextarea, classNames, Calendar, Message, TabView, TabPanel, DataTable, Column, Skeleton, Card} = primereact;

        const isValidJSON = (jsonString) => {
                try {
                    return JSON.parse(jsonString);
                } catch (e) {
                    return false;
                }
        }

        const Dialer = (props) => {
            const iframeRef = useRef(null);
            const [src, setSrc] =useState(`<?= $dialerSrc ?>`);
            const loginDialer = `<?= base_url('team/FollowLeads/login') ?>`;
            const { setCallHistoryList, numberFromHistroy } =useContext(DataTableContext);

            useEffect(() => {
                if(numberFromHistroy){
                    clickToCall(numberFromHistroy);  
                }
            },[numberFromHistroy])
            
            const clickToCall = (phoneNumber) => {
                if (iframeRef.current && iframeRef.current.contentWindow) {
                    console.log('ddd',phoneNumber);
                    iframeRef.current.contentWindow.postMessage(
                        {
                            type: "click_to_call",
                            data: {
                                phone_number: phoneNumber,
                            },
                        },
                        "*"
                    );
                }
            }

            const eventStore = async (event, data) => {
                if( typeof data.event == 'undefined' ){
                    data.event = data.type
                }

                let eventName = ['new_call', 'call_completed', 'newcallrecieved', 'callhangup'];

                if( eventName.includes(event) ){
                    await fetch(`<?= base_url('team/FollowLeadsReact/storeEventResponse') ?>`, {
                        method: 'post',
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify(data)
                    });

                    if(event == 'new_call' ){
                        props.onSetPhoneNumber(data.phone_number);           
                    }
                    if(event == 'call_completed'){
                        setCallHistoryList(data);
                    }
                }
            }
            

            const handleIframeMessage = (event) => {
                if (event.origin !== 'https://jeenasikho.smartpingcc.io') {
                    return;
                }
                let data = isValidJSON(event.data);
                if(data){
                    let findEvent;
                    if( data?.event ){
                        findEvent = data?.event;
                    }else{
                        findEvent = data?.type;
                    }
                    eventStore(findEvent, data);
                }
                
            };

            useEffect(() => {
                window.addEventListener('message', handleIframeMessage);
            },[])

            return (
                src ? (
                <React.Fragment>
                <div className="card">
                    <div className="card-body" style={{padding: '8px 15px 10px 15px'}}>
                        <iframe
                        src={src}
                        width="330"
                        height="420"
                        frameBorder="0"
                        allowFullScreen
                        title="Dialer"
                        allow="microphone"
                        ref={iframeRef}
                        ></iframe>
                    </div>
                </div>
                </React.Fragment>
                ) : <><h4>Dialer is not loading. Connect our support.</h4></>
            );
        }

        const FollowupForm = (props) => {
            
            const { setActiveTab } =useContext(DataTableContext);

            const [branch, setBranch] =useState(null);
            const [phoneNumber, setPhoneNumber] = useState(null);
            const { control, reset, handleSubmit, setValue, formState: { errors } } = useForm({});
            const [fields,setFields] =useState({});
            
            const [state,setState] = useState(null);
            const [city,setCity] = useState(null);
            const [bloodGroup,setBloodGroup] = useState([{name:'A+', code: 'A+'}, {name:'A-', code: 'A-'}, {name:'B+', code: 'B+'},
                                                                    {name:'B-', code: 'B-'}, {name:'O+', code: 'O+'}, {name:'O-', code: 'O-'},
                                                                    {name:'AB+', code: 'AB+'}, {name:'AB-', code: 'AB-'} ]);
            const [loading, setLoading] =useState(false);

            const [disposition,setDisposition] = useState(`<?= json_encode(DISPOSITION) ?>`);

            const [disLevelOne, setDisLevelOne] = useState(null);
            const [disLevelTwo, setDisLevelTwo] = useState(null);
            const [isSameWhatsapp, setIsSameWhatsapp] = useState(false);
            const [isSameAlternate, setIsSameAlternate] = useState(false);
            const [formResultStatus, setFormResultStatus] = useState(false);

            const branchList = () => {
                setLoading(true);
                fetch(`<?= base_url('team/FollowLeadsReact/getAllBranchs') ?>`)
                .then(response => response.json())
                .then(data => {setBranch(data); setLoading(false) } )
                .catch(error => console.error('Fetch error:', error));
            }

            const commingPhoneNumber = (phoneNumber) => {
                reset();
                props.setPatientDetails(null);
                
                if(phoneNumber.length == 10){
                    setValue('contact_number', phoneNumber);
                    setFields(prevFields => {
                        const resetFields = Object.keys(prevFields).reduce((acc, key) => {
                            acc[key] = null;
                            return acc;
                        }, {});
                        return { ...resetFields, contact_number: phoneNumber };
                    });
                    setLoading(true);
                    fetch(`<?= base_url('team/FollowLeadsReact/patientOrderFromKanSoft') ?>`, {
                        method: 'POST',
                        headers: {
                            "Content-Type" : "application/json"
                        },
                        body:JSON.stringify({contact_number: phoneNumber})
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('aaaa', data);
                        if(data !== null && data.length > 0){
                            props.setPatientDetails(data);
                            let diseases = data.map(item => item.disease || '').filter(Boolean).join(', ').replace(/\n/g, ' ');
                            let lastObj = (data.length > 0)? data[0]: data;
                            setFields(prevFields => 
                                        ({...prevFields, 
                                            pin_code: lastObj?.pincode, 
                                            patient: lastObj?.customeR_NAME,
                                            state: {name: lastObj?.state, code: lastObj?.state},
                                            city: {name: lastObj?.district, code: lastObj?.district},
                                            height: lastObj?.height,
                                            weight: lastObj?.weight,
                                            alternate_number: lastObj?.alternate_Number,
                                            diseases: diseases,
                                            blood_group: {name: lastObj?.blood_Group, code: lastObj?.blood_Group} 
                                        })
                            );
                            setState([{name: lastObj?.state, code: lastObj?.state}]); 
                            setCity([{name: lastObj?.district, code: lastObj?.district}]) 

                            setValue('state', {name: lastObj?.state, code: data?.state})
                            setValue('city', {name: lastObj?.district, code: data?.district} )
                            setValue('blood_group', {name: lastObj?.blood_Group, code: lastObj?.blood_Group})
                            
                            setValue('pin_code', lastObj?.pincode)
                            setValue('patient', lastObj?.customeR_NAME)
                            setValue('height', lastObj?.height)
                            setValue('weight', lastObj?.weight)
                            setValue('alternate_number', lastObj?.alternate_Number)
                            setValue('diseases', diseases)

                        }
                        setLoading(false)
                        setActiveTab(0);
                        setIsSameWhatsapp(false);
                        setIsSameAlternate(false);
                    })
                    .catch(error => setLoading(false));
                }
            }

            const resetFields = () => {
                setFields(''); 
                reset(); 
                setIsSameWhatsapp(false);
                setIsSameAlternate(false);
            }

            const handleDispositionLevelOne = () => {
                let decodeDisposition = Object.keys(JSON.parse(disposition));
                let disOneOption = [];
                decodeDisposition.forEach((item) => {
                    disOneOption.push({name: item, code: item});
                })
                setDisLevelOne(disOneOption)
            }

            const handleDispositionLevelTwo = (one) => {
                let decodeDisposition = JSON.parse(disposition);
                let disTwoOption = [];
                if(typeof decodeDisposition[one['name']] !== 'undefined' && decodeDisposition[one['name']]){
                    decodeDisposition[one['name']].forEach((item) => {
                        disTwoOption.push({name: item, code: item});
                    })
                    setDisLevelTwo(disTwoOption);
                }
            }
            
            
            useEffect(() => {
                handleDispositionLevelOne();
                branchList();
            },[]);


            const onSubmit = async (data) => {
                setLoading(true);
                fetch(`<?= base_url('team/FollowLeadsReact/submitAgentDisposition') ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(fields)
                })
                .then(response => response.text())
                .then(data => { 
                    setActiveTab(() => 
                                fields?.disposition_level_1?.name === "Confirm Followup" ? 2 : 1
                    ); 
                    setFormResultStatus(data); setFields(''); reset(); hideMessage(), setLoading(false); setIsSameWhatsapp(false); setIsSameAlternate(false); })
                .catch(error => {console.error('Fetch error:', error); setFormResultStatus('error'); setFields(''); reset(); hideMessage(); setLoading(false);setIsSameWhatsapp(false); setIsSameAlternate(false); });
            }

            const hideMessage = () => {
                setTimeout(() => {
                    setFormResultStatus(null);
                },3000);
            }

            const onInputChange = (e) => {
                let { name, value} = e.target;
                setFields({...fields,[name]:value})
            }

            const onSelectChange = (e,name) => {
                let value = e.value
                setFields({...fields,[name]:value})
            }

            const handleChangeBranch = (value) => {
                setLoading(true);
                fetch(`<?= base_url('team/FollowLeadsReact/branchAddress') ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({id: value.code })
                })
                .then(response => response.json())
                .then(data => { 
                    setValue('pin_code', data?.pin_code)
                    setValue('address', data?.address)
                    setValue('state', {name: data?.state, code: data?.state})
                    setValue('city', {name: data?.district, code: data?.district} )
                    setFields(prevFields => 
                        ({...prevFields,
                            pin_code: data?.pin_code,
                            address: data?.address, 
                            state: {name: data?.state, code: data?.state}, 
                            city: {name: data?.district, code: data?.district} 
                        })); 
                        setState([{name: data?.state, code: data?.state}]); 
                        setCity([{name: data?.district, code: data?.district}]) 
                        setLoading(false);
                })
                .catch(error => console.error('Fetch error:', error));
            }

            const handleSameNumber = (isChecked, fieldName) => {
                if( fields?.contact_number?.length == 10 ){
                    if( fieldName == 'alternate_number' ){
                        setIsSameAlternate(isChecked)
                    }else if(fieldName == 'whatsapp_number' ){
                        setIsSameWhatsapp(isChecked)
                    }
                    if( isChecked ){
                        setValue(fieldName, fields?.contact_number)
                        setFields({...fields, [fieldName]: fields?.contact_number});
                    }else{
                        setValue(fieldName, null)
                        setFields({...fields, [fieldName]: null});
                    }
                }
            }

            return (
                <div className="row">
                    <div className="col-md-9">
                        <?php include APPPATH . "views/team/reactDial/FollowupForm.php" ?>
                    </div>
                    <div className='col-md-3'>
                        <Dialer onSetPhoneNumber = {commingPhoneNumber} />
                    </div>
                </div>
            );
        };

        

       const PatientDetailsByKan = () => {
            const { patientDetails } = useContext(DataTableContext);

            const rowClassName = (rowData) => {
                return {
                    'row-delivered': rowData.orderStatus == 'DELIVERED',
                };
            };
            
            const copyToClipboard = (text) => {
                navigator.clipboard.writeText(text);
            };
            const copyableColumnTemplate = (rowData, options) => {
                const text = rowData[options.field];
                return (
                    <span
                        style={{ cursor: 'pointer' }}
                        onClick={() => copyToClipboard(text)}
                        title="Click to copy"
                    >{text}</span>
                );
            };

            return(
                <DataTable value={patientDetails} paginator  rows={10} rowClassName={rowClassName}>
                    <Column field="enquiry_No" header="Enq NO" ></Column>
                    <Column field="orderNumber" header="Order NO" ></Column>
                    <Column field="dispositioN_NAME" header="Disposition" ></Column>
                    <Column field="cC_Name" header="CC Name" ></Column>
                    <Column field="agent_remark" header="Agent Remark" ></Column>
                    <Column field="aV_REMARK" header="AV Remark" ></Column>
                    <Column field="customeR_NAME" header="Customer Name" body={copyableColumnTemplate} ></Column>
                    <Column field="district" header="District" ></Column>
                    <Column field="pincode" header="Pincode" ></Column>
                    <Column field="orderPrice" header="Price" ></Column>
                    <Column field="scheme_Name" header="Scheme Name" ></Column>
                    <Column field="dealer_code" header="Dealer Code" ></Column>
                    <Column field="schemeCode" header="Scheme Code" ></Column>
                    <Column field="orderStatus" header="Dealer Status" ></Column>
                    <Column field="orderDate" header="Order Date" ></Column>
                    <Column field="state" header="State" ></Column>
                    <Column field="tehsil" header="Tehsil" ></Column>
                </DataTable>
            )
       }

       const MyFollowUps = () => {
            const [myFollowUpData, setMyFollowUpData] = useState(null);
            const [loading, setLoading] = useState(false);
            const [totalFollow, setTotalFollow] = useState(0)
            const param = {
                first: 0,
                rows: 10,
                page: 1,
                sortField: null,
                sortOrder: null,
                search: '',
                searchRole: null,
            }
            const [filters, setFilters] = useState(param);

            const onPage = (event) => {
                setFilters(event);
                loadLazyData(event);
            };

            const loadLazyData = (parameter) => {
                setLoading(true);
                fetch(`<?= base_url('team/FollowLeadsReact/followStatusDatatable') ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(parameter)
                })
                .then(response => response.json())
                .then(data => { 
                    setMyFollowUpData(data?.data);
                    setTotalFollow(data?.recordsTotal);
                    setLoading(false);
                })
                .catch(error => console.error('Fetch error:', error));
            };

            useEffect(() => {
                loadLazyData(filters);
            },[]);

            return (
                <DataTable value={myFollowUpData} paginator  first={filters.first} lazy loading={loading} rows={filters.rows} totalRecords={totalFollow} onPage={onPage} >
                    <Column field="#" header="#" ></Column>
                    <Column field="patient" header="Patient Name" ></Column>
                    <Column field="contact_number" header="Contact Number" ></Column>
                    <Column field="remark" header="Remark" ></Column>
                    <Column field="disposition_level_2" header="Disposition" ></Column>
                    <Column field="time" header="Time" ></Column>
                    <Column field="created_at" header="Date" ></Column>
                </DataTable>
            )
       }

       const HospitalBooking = () => {
            const [myBookingData, setMyBookingData] = useState(null);
            const [loading, setLoading] = useState(false);
            const [totalBooking, setTotalBooking] = useState(0)
            const param = {
                first: 0,
                rows: 10,
                page: 1,
                sortField: null,
                sortOrder: null,
                search: '',
                searchRole: null,
            }
            const [filters, setFilters] = useState(param);

            const onPage = (event) => {
                setFilters(event);
                loadLazyData(event);
            };

            const loadLazyData = (parameter) => {
                setLoading(true);
                fetch(`<?= base_url('team/FollowLeadsReact/preBookDatatable') ?>`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(parameter)
                })
                .then(response => response.json())
                .then(data => { 
                    setMyBookingData(data?.data);
                    setTotalBooking(data?.recordsTotal);
                    setLoading(false);
                })
                .catch(error => console.error('Fetch error:', error));
            };

            useEffect(() => {
                loadLazyData(filters);
            },[]);
            return (
                <DataTable value={myBookingData} paginator  first={filters.first} loading={loading} lazy rows={filters.rows} totalRecords={totalBooking} onPage={onPage} >
                    <Column field="#" header="#" ></Column>
                    <Column field="patient" header="Patient Name" ></Column>
                    <Column field="contact_number" header="Contact Number" ></Column>
                    <Column field="branch" header="Branch" ></Column>
                    <Column field="disposition_level_2" header="Disposition" ></Column>
                    <Column field="appointment_date" header="Appointment Date" ></Column>
                    <Column field="created_at" header="Created Date" ></Column>
                </DataTable>
            )
       }

       const TabSystem = ({activeTab}) => {
           const { setActiveTab } =useContext(DataTableContext);
            return(
                <div className="card" style={{ marginTop: "5px" }}>
                    <div className='card-body' style={{padding: '8px 15px 10px 15px'}} >
                        <TabView activeIndex={activeTab} onTabChange={(e) => setActiveTab(e.index)} >
                            <TabPanel header="KanSoft History">
                                <PatientDetailsByKan />
                            </TabPanel>
                            <TabPanel header="My Follow Up">
                                <MyFollowUps />
                            </TabPanel>
                            <TabPanel header="Hospital Booking">
                                <HospitalBooking />
                            </TabPanel>
                        </TabView>
                    </div>
                </div>
            )
       }

       const CallHistory = (props) => {

            const callerRef = useRef(null)
            const [callList, setCallList] =useState(null);

            useEffect(() =>{
                callListHistory();
                if(props?.callHistoryList !== null){
                    callerRef.current.insertAdjacentHTML('afterbegin',`<div class='caller_details'>
                                                        <div class='caller_image'>
                                                        <span class='cursor-pointer'><i class="text-2xl mb-3 text-color-secondary pi pi-phone"></i></span>
                                                        </div>
                                                        <div class='caller_info'>
                                                        <div class='caller_name'>
                                                            Caller
                                                        </div>
                                                        <div class='caller_phoneNumber'>
                                                            ${props?.callHistoryList?.phone_number || 'N/A'}
                                                        </div>
                                                        </div>
                                                        <div class='caller_time'>
                                                            ${props?.callHistoryList?.duration || 'N/A'}
                                                        </div>
                                                    </div>`);
                }
            },[props?.callHistoryList])

            const callListHistory = () => {
                fetch(`<?= base_url('team/FollowLeadsReact/callHistoryList') ?>`)
                .then(response => response.json())
                .then(data => setCallList(data))
                .catch(error => console.error('Fetch error:', error));
            }

            const callByButtonHistory = (phoneNumber) => {
                props.handleCallFromHistroy(phoneNumber);
            }

            return(
                <Card subTitle="Today Call Logs">
                <div className='caller-container' ref={callerRef} >
                    {
                        (callList?.length > 0)?
                            callList.map((item) => 
                            <div class='caller_details'>
                                <div class='caller_image'>
                                <span className='cursor-pointer' onClick={(e) => props.setNumberFromHistroy(item?.to_call) }><i class="text-2xl mb-3 text-color-secondary pi pi-phone"></i></span>
                                </div>
                                <div class='caller_info'>
                                <div class='caller_name'>
                                    Caller
                                </div>
                                <div class='caller_phoneNumber'>
                                    {item?.to_call || 'N/A'}
                                </div>
                                </div>
                                <div class='caller_time'>
                                {(() => {
                                    try {
                                    let parsedResponse = JSON.parse(item?.response);
                                        return parsedResponse?.duration || 'N/A';
                                    } catch (e) {
                                        console.error("Invalid JSON:", e);
                                        return 'N/A';
                                    }
                                })()}
                                </div>
                            </div>
                            )
                        :''
                    }
                </div>
                </Card>
            )
       }
       
        const DataTableContext  = React.createContext();

        const App = () => {
            const [patientDetails, setPatientDetails] =useState(null);  
            const handlePatientDetails = (data) => {
                setPatientDetails(data)
            }
            const [callHistoryList, setCallHistoryList] =useState(null);
            const [numberFromHistroy, setNumberFromHistroy] = useState(null);
            const [activeTab, setActiveTab] = useState(1);

            return(
                <DataTableContext.Provider value={{ patientDetails, setCallHistoryList, numberFromHistroy, setActiveTab }}>
                    <FollowupForm setPatientDetails = {handlePatientDetails} />
                    <div className='row'>
                        <div className='col-md-9'>
                            <TabSystem activeTab={activeTab} />
                        </div>
                        <div className='col-md-3'>
                            <CallHistory callHistoryList={callHistoryList} setNumberFromHistroy={setNumberFromHistroy}  />
                        </div>
                    </div>
                </DataTableContext.Provider>
            )
        }

        const rootElement = document.getElementById('root');
        ReactDOM.createRoot(rootElement).render(<App />);
    }


  </script>
</body>
</html>