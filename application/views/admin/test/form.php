<form action="https://admin.hiims.in/admin/test/photo/140829" class="form-horizontal" enctype="multipart/form-data" method="post" accept-charset="utf-8">
        <div class="row">
            <div class="col-md-6">
                <div id="my_camera" style="width: 300px; height: 200px;"><div></div><video autoplay="autoplay" style="width: 300px; height: 200px;"></video></div>
                <br>
                <input type="button" value="Take Photo" onclick="take_snapshot()">
                <input type="hidden" name="image" class="image-tag">
            </div>
            <div class="col-md-4">
                <div id="results">Patient Photo will appear here...</div>
            </div>
            <div class="col-md-12 text-left">
                <br>OR<br>
                <input type="file" name="patientImage" class="image-tagssss">
            </div>
           <input type="test" name="patientid" class="image-tagssss">
            <div class="col-md-12 text-left mb-5">
                <br>
                <button class="btn btn-success">Submit</button>
            </div>
        </div>
    </form>