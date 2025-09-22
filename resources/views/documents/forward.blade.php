<div class="modal fade" id="modal-forward">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">ACTION</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form id="forward-form" method="POST" action="{{ url('/documents') }}/[document-id]">
                    @csrf
                    <input type="hidden" name="id" id="document-id">

                    
                    <div class="form-group">
                        <label for="status">ACTION<span style="color: red;">*</span></label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="">Select Action</option>
                            <option value="Forward">Forward</option>
                            <option value="Release">Release</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="type">TYPE</label>
                        <input type="text" name="type" id="type" class="form-control" readonly>
                    </div>

                    <div class="form-group">
                        <label for="remarks">REMARKS</label>
                        <input type="text" name="remarks" id="remarks" class="form-control" readonly>
                    </div>
                    <!-- <div class="form-group">
                        <label for="type">TYPE <span style="color: red;">*</span></label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="Memo">Memo</option>
                            <option value="Purchase Request">Purchase Request</option>
                            <option value="Communication Letter">Communication Letter</option>
                        </select>
                    </div> -->
                    <div class="form-group">
                        <label for="concerned_unit">CONCERNED UNIT <span style="color: red;">*</span></label>
                        <select name="concerned_unit" id="concerned_unit" class="form-control" required>
                            <option value="">Select Unit</option>
                            <option value="TMS-OD">TMS-OD</option>
                            <option value="TMS-PMD">TMS-PMD</option>
                            <option value="TMS-RDD">TMS-RDD</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="remarks">REMARKS</label>
                        <input type="text" name="remarks" id="remarks" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Forward</button>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->