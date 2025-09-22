<div class="modal fade" id="modal-doc">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">NEW DOCUMENT</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                {{-- The action should ONLY point to documents.store --}}
                <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="requisitioner">REQUISITIONER <span style="color: red;">*</span></label>
                        <input type="text" name="requisitioner" id="requisitioner" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="title">TITLE <span style="color: red;">*</span></label>
                        <input type="text" name="title" id="title" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="content">CONTENT <span style="color: red;">*</span></label>
                        <textarea name="content" id="content" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="type">TYPE <span style="color: red;">*</span></label>
                        <select name="type" id="type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="Memo">Memo</option>
                            <option value="Purchase Request">Purchase Request</option>
                            <option value="Communication Letter">Communication Letter</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="file_type">FILE TYPE <span style="color: red;">*</span></label>
                        <select name="file_type" id="file_type" class="form-control" required>
                            <option value="">Select File Type</option>
                            <option value="PDF">PDF</option>
                            <option value="Word Document">Word Document</option>
                            <option value="Image">Image</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="file">UPLOAD FILE <span style="color: red;">*</span></label>
                        <input type="file" name="file" id="file" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="remarks">REMARKS</label>
                        <input type="text" name="remarks" id="remarks" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
