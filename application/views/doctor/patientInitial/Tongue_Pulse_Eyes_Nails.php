<?php 
    $Tongue = $details;
    $tongueList = [ 'color_of_coating', 'swelling', 'ulcers', 'coating_thickness', 
    'shape',  'texture', 'saliva','sublingual_vein', 'red_dot_tongue' ];
    $tongueHistory = $pastHistory;
    visitHistory(['visitHistory' => $tongueHistory, 'singleData' => true ]);
?>
<section>
    <label class="form-group"><b>Tongue(जीभ)</b></label>
    <div class="row m-0">
        <div class="col-md-6 mb-20 imageUploadContainer">
            <div class="proof">
                <div class="imgArea" data-title="">
                    <input type="file" name="tongueList[image]" id="tongueImage" hidden accept="image/*" data-val="<?= $Tongue['tongueList']['tongue_image']??'' ?>" />
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <h4>Upload Image</h4>
                    <p>Image size must be less than <span>5MB</span></p>
                </div>
                <button class="selectImage" type="button">Select image</button>
            </div>
        </div>
        <div class="col-md-6">
            <?php 
                if(isset($Tongue['tongueList']['tongue_image']) && $Tongue['tongueList']['tongue_image'] ){ ?>
                   <a href="<?= base_url($Tongue['tongueList']['tongue_image']) ?>" target="_blank"><img src="<?= base_url($Tongue['tongueList']['tongue_image']) ?>" style="height: 200px; width: 100%; object-fit: fill;" /></a>
            <?php  }?>
            
        </div>
        <?php foreach($tongueList as $key => $value){ 
                if($value == 'Tongueimage'){
                    continue;
                }
                ?>
                <div class="col-md-4">
                    <label><?= ucwords(str_replace('_', ' ', $value))."<span class='text-danger'></span>" ?></label>
                    <textarea class='form-control' name="tongueList[<?= $value ?>]" ><?= $Tongue['tongueList'][$value]??'' ?></textarea>
                </div>
        <?php } ?>
    </div>
    <label class="mt-2"><b>Pulse(नाडी)</b></label>
    <div class="row m-0">
        <?php $Pulse = ['Vaat' ,'Pitta', 'Kapha', 'Eyes', 'Nails']; ?>
        <?php foreach($Pulse as $key => $value){ ?>
                <div class="col-md-4 form-group">
                    <label style="font-size: <?= ($key >2)? '15px;':'normal'; ?> font-weight: <?= ($key >2)? '800':'500'; ?> " ><?= $value ?><span class='text-danger'></span></label>
                    <input type="text"  name="pulse[<?= $value ?>]" value="<?= $Tongue['pulse'][$value]??'' ?>" class="form-control no-paste"  >
                </div>
        <?php  } ?>
    </div>
    <label class="col-md-12"><b>Remarks</b></label>
    <div class="col-md-12">
        <textarea type='text' rows="6" name='Tongue[summary_remark]' rows="1" class='form-control m-0'><?= ($Tongue['Tongue']['summary_remark']?? '') ?></textarea>
    </div>
    <script>
        var fileTypes = [
                "image/jpeg",
                "image/png",
                "image/jpg",
                "image/webp"
            ];
            function validFileType(file) {
                return fileTypes.includes(file.type);
            }

            let inputHidden = document.querySelector("#tongueImage");
            let triggerInput = document.querySelector(".selectImage");
            let imgArea = document.querySelector(".imgArea");

            triggerInput.addEventListener("click",function(){
                inputHidden.click();
            })

            inputHidden.addEventListener("change",function(e){
                let image = e.target.files[0];
                if(!validFileType(image)){
                    alert("invalid file type");
                    return;
                }
                if(image.size > 5097152){
                    alert("image size must be less than 2MB");
                    return;
                }else{
                    const reader = new FileReader();
                    reader.addEventListener("load",function(){
                        const allImgs = document.querySelectorAll(".imgArea img");
                        allImgs.forEach((img) => {
                            img.remove();
                        })
                        const imgUrl = reader.result;
                        const img = document.createElement("img");
                        img.src = imgUrl;
                        imgArea.appendChild(img);
                        imgArea.classList.add("active");
                        imgArea.dataset.title = image.name;
                    })
                    reader.readAsDataURL(image);
                }
            })
    </script>
</section>
