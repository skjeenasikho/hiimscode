
<style>
  .form_checkbox input[type=checkbox] {
    margin-right: 2rem;
  }
    .form-group {
    margin-bottom: 5px;
    }
    td{
    padding-bottom: 1px;
    }
    .form-group label {
    font-size: 1rem;
    font-weight: 600;
    padding-left: 0px;
    }
    .background-design{
    background: #fbfbfb;
    box-shadow: 1px 0px 4px 0px #a1a1a1;
    margin-bottom: 20px;
    }
    input{
    border: 1px solid #bfbfbf;
    border: 1px solid #bfbfbf;
    padding-left: 5px;
    border-radius: 5px;
    margin-top: 6px;
    }
    .btn {
    margin-bottom: 10px;
    }
`    .diet-history textarea{
    border: none;
    border-bottom: 1px solid #000;
    background: none;
    }
    .diabetes1{
    display:none;
    }
    .diabetes2{
    display:none;
    }
    .diabetes3{
    display:none;
    }
    .diabetes4{
    display:none;
    }
    .diabetes5{
    display:none;
    }
    .allergic1{
    display:none;
    }
    .allergic2{
    display:none;
    }
    .allergic3{
    display:none;
    }
    .allergic4{
    display:none;
    }
    .allergic5{
    display:none;
    }
    .allergic6{
    display:none;
    }
    .allergic7{
    display:none;
    }
    .allergic8{
    display:none;
    }
    .allergic9{
    display:none;
    }`

    .initial-listing{
      margin-bottom: 20px;
      width: 50%;
    }
    .initial-listing li{
      background: #d4edda;
      padding: 10px;
      color: #155724;
    }

      .accordion_head {
      background-color:#4c4d54;
      color: white;
      cursor: pointer;
      font-family: arial;
      font-size: 14px;
      margin: 0 0 1px 0;
      padding: 7px 11px;
      font-weight: bold;
  }
  .accordion_body {
    background: #f1f1f1;
}
  .accordion_body p {
      padding: 18px 5px;
      margin: 0px;
  }
  .plusminus {
      float:right;
  }

  .fa{
    font-size: 7px;
    line-height: 10px;
    vertical-align: middle;
    padding-right: 10px;
  }

  .table.text-on-top td{
    vertical-align:top;
  }

  /* .init-points label{
    color: #fbfbfb;
  } */

  .accordion_head.childAccordionHead {
    background: #fff;
    /* border: 1px solid #000; */
    color: #494949;
    box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
}

.swal2-confirm.swal2-styled.swal2-default-outline, .swal2-cancel.swal2-styled.swal2-default-outline{
    color: #fff !important;
    padding: 0.5em !important;
    font-size: 14px;
}

.swal2-confirm.swal2-styled.swal2-default-outline{
  background-color: #70ac3d !important;
}

.fa {
    font-size: 16px;
    line-height: 20px;
    margin-left: 2px;
}

.arror-content {
    animation: bounce 2s infinite;
    padding: 8px;
    background: #17a2b8;
    width: 36px;
    color: white;
    border-radius: 100%;
    cursor: pointer;
    z-index: 1000;
    position: relative;
}

/* .arror-content.upArrow{
  position: absolute;
  right: 44px;
  z-index: 2;
} */

.arror-content.downArrow {
    float: right;
    margin-right: -18px;
}

.arror-content.upArrow {
    float: right;
    margin-right: -18px;
}

@keyframes bounce {
	0%, 20%, 50%, 80%, 100% {
    transform: translateY(0);
  }
	40% {
    transform: translateY(-15px);
  }
	60% {
    transform: translateY(-10px);
  }
}

@media print {
    .row {
      display: -ms-flexbox;
      display: flex;
      -ms-flex-wrap: wrap;
      flex-wrap: wrap;
    }
    .col-md-4{
        flex: 0 0 33.333333%;
        max-width: 33.333333%;
    }
    .investigation-form-group {
        margin-left: 1rem;
    }
    .investigation-form-group-child {
        margin-left: 1.5rem;
    }
    .investigation-form-group p {
          margin: 0;
          color: #434343;
    }
    .investigation-form-group-child, .investigation-form-group{
        padding: 8px;
    }
    input[type="checkbox"] {
          -webkit-print-color-adjust: exact;
          background: url('./checked.png') center center no-repeat;
    }
}
</style>