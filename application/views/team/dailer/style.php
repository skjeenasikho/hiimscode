<link rel="stylesheet" href="<?php echo base_url(); ?>public/riktheme/daterangepicker/daterangepicker.css">
<style>

:root {
--iframeWidth: 330px;
}

.loader-container {
  background: #000;
  position: absolute;
  width: 100%;
  height: 100%;
  z-index: 1;
  opacity: .4;
}

.loader {
          position: relative;
  display: flex;
  top: 50%;
  left: 50%;
  z-index: ;
        }
        .loader:before , .loader:after {
            content: '';
            width: 15px;
            height: 15px;
            display: inline-block;
            position: relative;
            margin: 0  5px  ;
            border-radius: 50%;
            color: #FFF;
            background: currentColor;
            box-shadow: 50px 0 ,  -50px 0;
            animation: left 1s infinite ease-in-out;
          }
          .loader:after {
            color: #FF3D00;
            animation: right 1.1s infinite ease-in-out;
          }


        @keyframes right {
          0% , 100%{transform: translateY(-10px) }
          50% { transform: translateY(10px) }
        }

        @keyframes left {
          0% , 100%{ transform: translateY(10px) }
          50% { transform: translateY(-10px) }
        }


.dialerFrame{
    width: var(--iframeWidth);
    position: fixed;
    right: 2rem;
    z-index: 5;
    top: 4rem;

}

.dialerContainer {
    background: #fff;
    box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
}

.dialerFrame img {
    position: absolute;
    right: -8px;
    top: -17px;
    cursor: pointer;
    z-index: 2;
    max-width: 42px;

}

.dialerIframeAnimation{
    animation-name: btn !important;
    animation-duration: 2s !important;
    animation-iteration-count: infinite !important;
}

/* #dialerContainer {
    transition: all 0.3s ease-in-out;
    opacity: 1;
    transform: scale(1);
}

#dialerContainer.hide {
    opacity: 0;
    transform: scale(0.9);
} */

@keyframes btn {
    0% {
        transform: rotate(20deg);
    }
    10% {
        transform: rotate(-20deg);
    }
    20% {
        transform: rotate(20deg);
    }
    30%{
        transform: rotate(-20deg);
    }
    40%{
        transform: rotate(20deg);
    }
    50%{
        transform: rotate(-20deg);
    }
    60%{
        transform: rotate(20deg);
    }
    70%{
        transform: rotate(-20deg);
    }
    80%{
        transform: rotate(20deg);
    }
    90%{
        transform: rotate(-20deg);
    }
    100%{
        transform: rotate(20deg);
    }
}
    .dialerHeader{
        width: var(--iframeWidth);
    }


    .dailer-container{
        position: absolute;
        z-index: 1; 
        top: -31px; 
        right: 6px; 
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
        padding: 0 12px 0px 12px;
        background: white;
        width: 370px;
    }
    .dailer-container:hover{
        cursor: -webkit-grabbing; cursor: grabbing;
    }
    .dailerMinIcon{
        top: 1;
        right: 10px;
    }

    .dailerhead{
        width: 350px;
        height: 25px;
    }

    .dailerMinIcon{
        top: 2px;
        right: 0;
    }
    .dailerMinIcon i{
        cursor: pointer;
    }
    .hide{
        display: none;
    }
    .swal2-popup .swal2-styled.swal2-confirm {
        background-color: #4d5cf2 !important;
        font-size: 14px;
        color: #fff !important;
    }
    div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-deny) {
        border: 0;
        border-radius: .25em;
        background: initial;
        background-color: #dc3741;
        color: #fff !important;
        font-size: 13px;
    }

    .daterangepicker {
        background-color: #ffffff;
    }

    [id$="Datatable_wrapper"] .row:first-of-type { display: none; }

    

    table.dataTable.nowrap td, table.dataTable.nowrap th {
        white-space: normal !important;

    }

    table.dataTable.nowrap th {
        vertical-align: baseline;
    }

    table.dataTable .form-group{
        margin-bottom: 0;
    }

    .SerachDatatableFilter span {
        position: absolute;
        right: 0;
        z-index: 2;
        top: 0px;
        padding: 7px;
        background: transparent;
        color: black;
        cursor: pointer;
    }

    .form-error{
        background: #dc3545 !important;
        margin-right: 10px;
        color: white;
        padding: 4px;
    }

    .form-check{
        background: #155724 !important;
        margin-right: 10px;
        color: white;
        padding: 4px;
    }

    .kanSoftOrderByNumber, .cursor-pointer{
        cursor: pointer;
    }

    .call-history-ul li{
        display: flex;
        border-bottom: 1px solid rgb(209, 213, 219);
        padding: 5px 7px;
    }

    .call-history-ul li .callDetail {
        margin: auto;   
    }

    
    .callDialericon.text-center {
        box-shadow: rgba(0, 0, 0, 0.1) 0px 0px 5px 0px, rgba(0, 0, 0, 0.1) 0px 0px 1px 0px;
        padding: 2px;
        border-radius: 3px;
    }

    .callDuration{
        margin-left: auto;
        margin-right: auto;
    }

    .nav-link {
        display: block;
        padding: .1rem .5rem;
    }

    .nav-pills .nav-link.active, .nav-pills .show > .nav-link {
        color: #fff;
        background-color: #F79747;
        font-size: 13px;
    }

    .nav-pills > li > a, .nav-tabs > li > a {
        color: #6c857d;
        font-weight: 500;
        font-size: 13px;
    }

    .swal2-popup .swal2-styled.swal2-confirm {
        background-color: #28a745 !important;
        font-size: 13px;
        color: #fff !important;
        padding: 7px 18px;
    }

    div:where(.swal2-container) button:where(.swal2-styled):where(.swal2-cancel) {
        border: 0;
        border-radius: .25em;
        background: initial;
        background-color: #dc3741;
        color: #fff !important;
        font-size: 12px;
        padding: 6px 16px;
    }

    #pre_booking_contact_number {
        padding-right: 25px;
    }

    #callLogs::-webkit-scrollbar-track
    {
        -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.1);
        background-color: #F5F5F5;
        border-radius: 05px;
    }

    #callLogs::-webkit-scrollbar
    {
        width: 05px;
        background-color: #F79747;
    }

    #callLogs::-webkit-scrollbar-thumb
    {
        border-radius: 05px;
        background-color: #FFF;
        background-image: -webkit-gradient(linear,
                                        40% 0%,
                                        75% 84%,
                                        from(#F79747),
                                        to(#F79747),
                                        color-stop(.6,#F79747))
    }

    table.table-bordered.dataTable td, table.table-bordered.dataTable th {
        border-left-width: 0;
        vertical-align: baseline;
    }

    .dialerButton{
        color: #fff;
        background-color: #F79747;
        font-size: 13px;
    }

</style>