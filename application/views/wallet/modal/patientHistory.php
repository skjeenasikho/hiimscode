<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLongTitle">Upload Document</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action='<?= base_url("wallet/patientHistorySubmit") ?>' id="patientHistoryDoc" enctype='multipart/form-data' method="POST">
          <div class="modal-body">
              <input name='uhid' value='<?= $params['id'] ?>' type='hidden' > 
              <div class="form-group">
                  <label>File <span class="cred">*</span></label>
                  <input class="form-control" name="file" type="file" style="height: 36px !important;"  required accept=".jpg,.jpeg,.png,.pdf,.docx"  /> 
              </div>
              <div class="form-group">
                  <label>File Name <span class="cred">*</span></label>
                  <input class="form-control" name="fileName"  required /> 
              </div>
              <div class="form-group">
                  <label>File type <span class="cred">*</span></label>
                  <select name="fileType" class='form-control select2' required>
                      <option value=''>--Select--</option>
                      <option value='MISCELLANEOUS'>MISCELLANEOUS</option>
                      <option value='CGMREPORT'>CGMREPORT</option>
                      <option value='LABREPORT'>LABREPORT</option>
                      <option value='PRESCRIPTION'>PRESCRIPTION</option>
                      <option value='DIETLOG'>DIETLOG</option>
                      <option value='PROGRAMSPECIFICFILE'>PROGRAMSPECIFICFILE</option>
                  </select>
              </div>
              <div class="form-group">
                  <label>Description</label>
                  <textarea name="description" class="form-control" rows="5" ></textarea>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Upload</button>
          </div>
        </form>
    </div>
</div>

  