<style>

    .shudhiVoucher{
        padding: 0 10rem;
        margin-bottom: 20px;
    }

    .shudhiVoucher .bg {
        background-color: #F0F4F7;
    }

    .shudhiVoucher .white {
        color: white;
    }

    .shudhiVoucher .black {
        color: black;
    }

    .shudhiVoucher .bd {
        border-color: #E3EBF1;
    }

    .shudhiVoucher .text {
        color: #162D3D;
    }

    .shudhiVoucher .textD {
        color: #1c1b1b;
    }

    .shudhiVoucher .textL {
        color: #20455E;
    }

    .shudhiVoucher .textLL {
        color: #c1c1c1;
    }

    .shudhiVoucher .accent {
        color: #42c5d8;
    }

    /* Font Weights ¬ */
    .shudhiVoucher .light {
        font-weight: 300;
    }

    .shudhiVoucher .normal {
        font-weight: 400;
    }

    .shudhiVoucher .medium {
        font-weight: 500;
    }

    .shudhiVoucher .bold {
        font-weight: 600;
    }

    /* Globals ------------ */
    .shudhiVoucher html {
        margin: 0;
        background: #F0F4F7;
    }

    .shudhiVoucher body {
        display: flex;
        height: 100vh;
        width: 100vw;
        justify-content: center;
        align-items: flex-start;
        font-family: 'Roboto', sans-serif;
        color: #162D3D;
    }

    .shudhiVoucher button {
        font-family: 'Roboto', sans-serif;
    }

    .shudhiVoucher a {
        text-decoration: none;
    }

    .shudhiVoucher * {
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        text-rendering: optimizeLegibility;
    }

    .shudhiVoucher *, 
    .shudhiVoucher *:before, 
    .shudhiVoucher *:after {
        box-sizing: border-box;
    }

    .shudhiVoucher .easeSlow {
        -webkit-transition: all 1600ms cubic-bezier(0.19, 1, 0.22, 1);
        transition: all 1600ms cubic-bezier(0.19, 1, 0.22, 1);
    }

    .shudhiVoucher .ease {
        -webkit-transition: all 680ms cubic-bezier(0.19, 1, 0.22, 1);
        transition: all 680ms cubic-bezier(0.19, 1, 0.22, 1);
    }

    .shudhiVoucher .easeFast {
        -webkit-transition: all 230ms cubic-bezier(0.19, 1, 0.22, 1);
        transition: all 230ms cubic-bezier(0.19, 1, 0.22, 1);
    }

    /* --------------------- */

    .shudhiVoucher .bossWrapp {
        overflow: hidden;
        margin: 20vh 0 20vh 0;
        border-radius: 8px;
        width: 648px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-content: flex-start;
        justify-content: flex-start;
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
    }

    .shudhiVoucher .single {
        padding: 10px 30px;
        display: flex;
        flex-direction: row;
        background: white;
        border-bottom: 1px solid #E3EBF1;
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
        align-items: center;
        align-content: flex-start;
    }

    .shudhiVoucher .single:last-child {
        border-bottom: 0px solid #E3EBF1;
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
        border-bottom-right-radius: 8px;
        border-bottom-left-radius: 8px;
    }

    .single.centerContent {
        padding-top: 40px;
        padding-bottom: 40px;
    }

    .single.centerContent .icon{
        background: transparent;
    }

    .shudhiVoucher .icon {
        display: flex;
        margin: 0 15px 0 0;
        flex-direction: row;
        justify-content: center;
        align-items: center;
        align-content: center;
        background: #0b6c4b;
        width: 110px;
        height: 60px;
        border-radius: 50%;
    }

    .shudhiVoucher .text {
        /* display: flex; */
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
        align-content: flex-start;
        width: 100%;
        padding-left: 20px;
    }

    .shudhiVoucher .header {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        align-content: flex-start;
        width: 100%;
    }

    .shudhiVoucher .header h3 {
        font-size: 14px;
        margin: 0 0 8px 0;
    }

    .shudhiVoucher .header h5 {
        font-size: 14px;
        width: 80%;
        line-height: 1.4;
        font-weight: 300;
    }

    .shudhiVoucher .functions {
        margin: 0px 0 0 0;
        display: flex;
        justify-content: space-between;
        flex-direction: row;
        width: 80px;
    }

    .shudhiVoucher .functions span {
        font-size: 14px;
    }

    .shudhiVoucher .functions span:first-child {
        color: #577083;
    }

    .shudhiVoucher .functions span:last-child {
        color: #3899ec;
    }

    .shudhiVoucher .functions span:last-child:hover {
        cursor: pointer;
        text-decoration: underline;
        color: #0b6c4b;
    }

    .shudhiVoucher .btn.btn-outline-secondary:hover i{
        color: white;
    }

    .shudhiVoucher .functions span:last-child svg {
        margin: 0 0 0 9px;
        vertical-align: middle;
    }

    .shudhiVoucher .reveal {
        height: 68px;
    }

    .shudhiVoucher .cardTitle {
        font-size: 13px;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 300;
        color: #162D3D;
        padding: 0 30px;
        height: 72px;
        background: white;
        width: 100%;
        display: flex;
        align-content: center;
        align-items: center;
        border-bottom: 1px solid #E3EBF1;
        border-top-right-radius: 8px;
        border-top-left-radius: 8px;
    }

    .shudhiVoucher .cardTitle .searchField{
        right: 10px;
        width: 500px;
        top: 18px;
    }

    .shudhiVoucher .cardTitle .searchField input{
        padding: 15px;
    }

    .shudhiVoucher .soon {
        color: #FB7D33 !important;
    }

    .shudhiVoucher .claimed {
        background: #FAFBFC;
    }

    .shudhiVoucher .claimed .text .desc {
        height: 38px;
    }

    .shudhiVoucher .devider {
        background: #F7F9FB;
        width: 100%;
        font-size: 10px;
        font-weight: 400;
        text-transform: uppercase;
        letter-spacing: 1.4px;
        height: 36px;
        display: flex;
        align-items: center;
        padding: 0 30px;
    }

    .shudhiVoucher .noBd {
        border: 0px solid black;
    }

    .shudhiVoucher .empty{
        width: 60px;
        background: aliceblue;
        height: 60px;
        border-radius: 100%;    
    }

    .shudhiVoucher .empty i{
        display: flex;
        justify-content: center;
        line-height: 57px;
        font-size: 20px;
    }

    .centerContent{
        display: flex;
        justify-content: center;
    }

    .shudhiVoucher .icon .fa.fa-gift {
        font-size: 25px;
        color: #fff;
    }

    .shudhiVoucher .single .desc{
        width: 100%;
    }
    
    .loader {
    display: inline-block;
    position: absolute;
    z-index: 1;
    background: #000;
    width: 100%;
    height: 100%;
    opacity: .5;
}

.voucherCodeHead {
    background: #10163A !important;
    margin: 0;
    color: #fff;
    padding: 8px;
    font-size: 14px !important;
    text-align: center;
}
.loader::after,
.loader::before {
  content: '';  
  box-sizing: border-box;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  border: 2px solid #FFF;
  position: absolute;
  left: 40%;
  top: 38%;
  animation: animloader 2s linear infinite;
}
.loader::after {
  animation-delay: 1s;
}

.shudhiVoucher .single:nth-child(odd) {
    border-right: 1px solid #E3EBF1;
}

@keyframes animloader {
  0% {
    transform: scale(0);
    opacity: 1;
  }
  100% {
    transform: scale(1);
    opacity: 0;
  }
}

</style>

<div class="bossWrapp shudhiVoucher">
   <div class="cardTitle position-relative">
        VOUCHERS 
        <div class="searchField position-absolute">
            <div class="input-group mb-3">
                <input type="text" value="<?= $_GET['voucherId']??$_GET['phone']??'' ?>" class="form-control" id="searchInput" placeholder="Enter Phone Number or Voucher Code" oninput="checkAlphaNumeric(this)">
                <div class="input-group-append">
                    <button class="btn btn-outline-secondary" type="submit" id="searchSubmit"><i class="fa fa-search" aria-hidden="true"></i></button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="voucherContainer position-relative " id="voucherContainer">
        <span class="loader" style="display: none;"></span>
        <div class='voucherSection row ml-0 mr-0'>
            <div class="single centerContent col-12">
                <div class="icon">
                    <div class="empty iconType">
                        <i class="fa fa-search" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="text">
                    <div class="header searchResult">
                        <h3>Enter patient phone number or voucher to verify if the voucher is valid or exists.</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    
    var searchSubmit = document.getElementById('searchSubmit');
    var searchInput = document.getElementById('searchInput');
    var iconType = document.querySelector('.iconType');
    var searchResult = document.querySelector('.searchResult');
    var browserUrl = window.location.href;
    var objUrl = new URL(browserUrl);

    if (searchSubmit && searchInput) {
        var phoneRegex = /^\d{8,20}$/;
        var couponRegex = /^[A-Za-z0-9]+$/;

        var oldIcon = '<i class="fa fa-search" aria-hidden="true"></i>';
        var newIcon = '<i class="fa fa-spinner" aria-hidden="true"></i>';

        if( searchInput.value.length > 0 ){
            searchSubmit.inner    
        }

        const getProductList = (searchVal) =>{
            searchSubmit.innerHTML = newIcon;
            objUrl.search = `?${searchVal}`;
            window.history.replaceState({}, '', objUrl.toString());
            let myHeaders = new Headers();
            myHeaders.append("Authorization", `Bearer <?= OTC_AUTH_TOKEN ?>` );
            document.querySelector('.loader').style.display = 'block';
            fetch(`<?= OTC_API_URL ?>checkphone.php?${searchVal}`, {
                method: "GET",
                headers: myHeaders,
                redirect: "follow"
            }).then(response => response.text())
                .then(res => {
                    let result = JSON.parse(res);
                    if( result?.success && result?.data?.length > 0 ){
                        fetch(`<?= base_url('/voucher/getServicesByVoucher') ?>`, {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify(result?.data)
                        })
                        .then(response => response.text())
                        .then(details => {
                            if(details){
                                let data = JSON.parse(details);
                                let html = voucheCard(data);
                                document.querySelector('.voucherSection').innerHTML = html;
                                
                            }
                        })
                        .catch(error => console.error('Fetch error:', error))
                        .finally(() => {
                            document.querySelector('.loader').style.display = 'none';
                        });
                    }else{
                        document.querySelector('.voucherSection').innerHTML = notFound(result);
                        document.querySelector('.loader').style.display = 'none';
                    }
                    searchSubmit.innerHTML = oldIcon;
                })
                .catch(error => document.querySelector('.loader').style.display = 'none');
                
        }


        searchSubmit.addEventListener('click', function() {
            objUrl.search = '';
            let searchVal = searchInput.value;
            let urlString = '';
            if (phoneRegex.test(searchVal)) {
                urlString =  `phonenumber=${searchVal}`;
            } else {
                urlString =  `vouchercode=${searchVal}`;  
            }
            getProductList(urlString);
        
        });

        if( window.location.search ){
            let querySearch = new URLSearchParams(window.location.search);
            
            let urlString = querySearch.toString();
            if( querySearch.get('vouchercode') ){
                document.getElementById('searchInput').value = querySearch.get('vouchercode');
            }else if(querySearch.get('phonenumber')){
                document.getElementById('searchInput').value = querySearch.get('phonenumber');
            }
            getProductList(urlString);
            
        }

        const notFound = (data) => {
            return html = `<div class="single centerContent w-100">
                <div class="icon"><img src='<?= base_url('public/uploads/exclamation-warning-round-red-icon.png') ?>' style='width: 60px;'/></div>
                <div class="text">
                    <div class="header">
                        <h3>Voucher Error</h3>
                        <div class="desc">
                            Voucher not found for the provided coupon code and phone number. Please check and try again.
                        </div>
                    </div>
                    <div class="functions">
                    </div>
                </div>
            </div>`;
        }


        const voucheCard = (data) => {
            var html = `<div class="single col-12">
                            <div>
                                <h4 >${data.userdetail.name}</h4>
                                <p class="mb-0">
                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                    <span class='ml-2'>${data.userdetail.phone}</span>
                                </p>
                                <p class="mb-0">
                                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                    <span class='ml-2'>${data.userdetail.email}</span>
                                </p>
                            </div>
                        </div>`;
                        for (let key in data.services) {
                            html += `<h4 class='voucherCodeHead col-12' title='Copy' voucher="${key}" onclick={copyText(this)}>Voucher Code:  ${key}</h4>`;
                            let servicesList = data.services[key];
                            for(let element of servicesList){
                                console.log(element, 'element');
                                let urlStr = btoa(key);
                                let redirect = `<?= base_url('/') ?>${element.action}?patient_id=${data?.userdetail?.patientId}&type=${element.type}&v_code=${urlStr}&message=${encodeURIComponent(element.description)}&benefit=${element.benefit}&isExist=${data.isExist}&HTTP_REFERER=<?= isset($_GET['HTTP_REFERER']) && $_GET['HTTP_REFERER']?urldecode($_GET['HTTP_REFERER']):'';  ?>`;
                                let action = `<?= base_url('/') ?>voucher/rediretToPage?page=${encodeURIComponent(redirect)}`;
                                let ancher = (element.isRedeem)
                                                ? `<a href='javascript:;' disabled><span class='text-danger'>Redeem</span></a>`
                                                : `<a href='${action}'><span>Claim <span><i class="fa fa-angle-right"></i></span></span></a>`;


                                html += `<div class="single col-6">
                                            <div class="icon"><i class="fa fa-gift" aria-hidden="true"></i></div>
                                            <div class="text">
                                                <div class="header">
                                                    <h3>${element.title}</h3>
                                                    <div class="desc">
                                                        <h5>${element.description}</h5>
                                                    </div>
                                                    <h3>${element.benefit}</h3>
                                                </div>
                                                
                                            </div>
                                            <div class="functions">
                                                    <span class="soon"></span>
                                                    ${ancher}
                                                </div>
                                        </div>`;
                            }   
                        }
            return html;
        }

        function copyText($this) {
            const voucher = $this.getAttribute('voucher');
            console.log(voucher);

            navigator.clipboard.writeText(voucher)
                .then(() => {
                    $this.innerText = 'Copied';
                    setTimeout(() => {
                        $this.innerText = 'Copy';
                    }, 2000);
                })
                .catch(err => {
                    alert("Failed to copy: " + err);
                });
        }

        const countdown = (data) => {
            if(data?.expireAt){
                let current =  new Date();
                let expire  = new Date(data?.expireAt)

                let yearDiff  = expire.getFullYear() - current.getFullYear();
                let monthDiff = expire.getMonth() - current.getMonth();
                let dayDiff   = expire.getDate() - current.getDate();

                if( current > expire  ){
                    let m = expire.getMonth() - 1;
                    let d = expire.getDate();

                    if(m < 10 ){
                        m = `0${m}`;
                    }
                    if(d < 10 ){
                        d = `0${d}`;
                    }
                    return `${data.uuid} voucher is expired on ${expire.getDate()}-${m}-${expire.getFullYear()}`;
                }


                // console.log('monthDiff', monthDiff)
                // console.log('dayDiff', dayDiff)

                // if( monthDiff > 1 && dayDiff > 0 ){
                //     if(monthDiff < 10 ){
                //         monthDiff = `0${monthDiff-1}`;
                //     }
                //     if(dayDiff < 10 ){
                //         dayDiff = `0${dayDiff}`;
                //     }
                //     return `Only ${monthDiff} month and ${dayDiff} days left to claim`;
                // }else if( monthDiff < 1 && dayDiff > 0 ){
                //     if(dayDiff < 10 ){
                //         dayDiff = `0${dayDiff}`;
                //     }
                //     return `Only ${dayDiff} days left to claim`;
                // }else{
                //     return `Check your condiction.`;
                // }
            }
            return '';
            
        }
    }

    

</script>