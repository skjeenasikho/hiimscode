<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-toast-plugin/1.3.2/jquery.toast.css" integrity="sha512-8D+M+7Y6jVsEa7RD6Kv/Z7EImSpNpQllgaEIQAtqHcI0H6F4iZknRj0Nx1DCdB+TwBaS+702BGWYC0Ze2hpExQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://admin.hiims.in/public/riktheme/css/default-assets/datatables.bootstrap4.css">
	 <link rel="stylesheet" href="https://admin.hiims.in/public/riktheme/css/default-assets/responsive.bootstrap4.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>


<style>

.card{
  box-shadow: none !important;
}

.dataTables_wrapper input[type="search"]{
    height: 33px;
    width: 220px !important;
    border-radius: 6px;
}

.error{
  color: #aa2323;
  font-size: 12px !important;
}

.walletPaymentForm #picture__input, .walletPaymentForm #picture__inputs, .walletPaymentForm #picture__input_edit {
  display: none;
}

span.cred {
  color:red;
}

.walletPaymentForm .picture {
  width: 310px;
  aspect-ratio: 23/7;
  background: #ddd;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #aaa;
  border: 2px dashed currentcolor;
  cursor: pointer;
  font-family: sans-serif;
  transition: color 300ms ease-in-out, background 300ms ease-in-out;
  outline: none;
  overflow: hidden;
}

.walletPaymentForm .picture:hover {
  color: #777;
  background: #ccc;
}

.walletPaymentForm .picture:active {
  border-color: turquoise;
  color: turquoise;
  background: #eee;
}

.walletPaymentForm  .picture:focus {
  color: #777;
  background: #ccc;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
}

.walletPaymentForm .picture__img, .walletPaymentForm .picture__img_edit  {
  max-width: 100%;
}

span.danger {
  margin-left: 17px;
  font-size: 11px;
}

.wallet-container .modal-content , #bootstrapPopup .modal-content{
    border-radius: 1rem;
}

.errorInputBorder{
  border: 1px solid #aa2323;
}

.transparentBtn{
    border: 1px solid #d1d5db;
    color: #4b5563;
    padding: 3px 5px;
    background-color: #ffffff;
    font-weight: 400;
}

.transparentBtn:hover{
    background: #f3f4f6;
    border-color: #d1d5db;
    color: #4b5563;
}

.packageContainer a{
  color: #7650e5
}

.packageRow:hover {
    cursor: pointer;
}

.border-less.badge-success {
    color: #28a745 !important;
    background-color: transparent;
    border: 1px solid #28a745;
    font-size: 11px;
}

.border-less.badge-danger {
    color: #dc3545;
    background-color: transparent;
    border: 1px solid #dc3545;
    font-size: 11px;
}

.walletActionellipsis {
    background: none;
    border: none;
    padding: 0;
}

.walletActionellipsis i {
    font-size: 16px;
    padding: 8px;
}

.border-less.badge-info, .border-less.badge-success, .border-less.badge-danger , .border-less.badge-info , .btn-secondary:hover{
    background: none !important;
}



.btn-secondary:not(:disabled):not(.disabled).active, .btn-secondary:not(:disabled):not(.disabled):active, .show>.btn-secondary.dropdown-toggle {
    color: #fff;
    background: none !important;
}

div.dataTables_wrapper div.dataTables_processing{
  /*box-shadow: rgba(6, 24, 44, 0.4) 0px 0px 0px 2px, rgba(6, 24, 44, 0.65) 0px 4px 6px -1px, rgba(255, 255, 255, 0.08) 0px 1px 0px inset !important;*/
  margin-top: 26px !important;

}

.mmbReturnReader button.swal2-confirm.swal2-styled, button.swal2-cancel.swal2-styled, button.swal2-deny.swal2-styled {
    /* padding: 12px 94.6px; */
    color: #fff !important;
    font-size: 13px !important;
    border-radius: 0px;
    margin: 0;
}

.mmbReturnReader button.swal2-confirm.swal2-styled{
  background: #2f6146 !important;
}
  
.mmbReturnReader button.swal2-deny.swal2-styled{
  background: #a9a9a9 !important;
}

.swal2-popup.mmbReturnReader{
  width: 26em !important;
  padding: 0 !important;
}

.mmbReturnReader div:where(.swal2-container) div:where(.swal2-actions) {
    align-items: end;
    justify-content: center;
    width: auto;
    width: 100%;
}

.mmbReturnReader .swal2-title{
    font-size: 1.4em !important;
}

@media (min-width: 576px){
  .modal-dialog {
      max-width: 750px;
      margin: 1.75rem auto;
  }
}

@media (min-width: 1200px){
  .modal-dialog {
      max-width: 1200px;
      margin: 1.75rem auto;
  }

  .payuModal .modal-dialog {
      max-width: 750px;
      margin: 1.75rem auto;
  }
}

#countdownModal, #payuModal , #adv_payuModal, #ins_payuModal {
  z-index: 1100 !important;
  background: rgba(0,0,0,0.5);
}

.p-fieldset fieldset, .card {
  /* border-radius: 0px 15px 0px 15px; */
  border-radius: 0px 0px 0px 0px;
}

.nav-pills .nav-link.active, .nav-pills .show > .nav-link {
  color: #fff !important;
  background-color: #0b6c4b;
  font-size: 15px;
  text-decoration: none !important;
}

.nav-pills .nav-link {
  border-radius: 0rem;
  text-decoration: underline !important;
  color: #0b6c4b !important
}

</style>