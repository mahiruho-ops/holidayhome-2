<?php defined('BASEPATH') OR exit('No direct script access allowed');

//var_dump($subjects);

?>

<div class="box">

	<div class="box-header">

		<h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('Fund Transfer'); ?></h2>

		

 </div>

	<div class="box-content">

    <div class="row">

       <div class="col-lg-12">

        <p class="introtext"><?php echo lang('enter_info'); ?></p>



        <div class="col-sm-6">

          <div class="form-group">

            <label>Form Allotment No.</label>

            <input type="text" name="" class="form-control" id="">

          </div>

        </div>

        <div class="col-sm-12">
          <div class="panel-group">
            <div class="panel panel-default">
              <div class="panel-heading">Allotment Details</div>
              <div class="panel-body">
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>hii</label>
                    <input type="text" name="" id="" class="form-control" readonly>
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="panel panel-default">
                    <div class="panel-heading">Scheme Details</div>
                    <div class="panel-body">Panel Content</div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="panel panel-default">
              <div class="panel-heading">Panel Header</div>
              <div class="panel-body">Panel Content</div>
            </div>
          </div>
        </div>























        <div class="col-sm-3">

          <div class="form-group">

            <label>Order Date</label>

            <input type="text" name="" class="form-control date" id="">

          </div>

        </div>

        

        <div class="col-sm-3">

          <label>Source</label>

          <div class="input-group">

            <input id="" type="text" class="form-control" name="" placeholder="">

            <span class="input-group-addon"><i class="glyphicon glyphicon-plus"></i></span>

          </div>

        </div>

                <div class="clearfix"></div>



        

        <div class="col-sm-3">

          <label>Initial Order</label>

          <div class="input-group">

            <input id="" type="text" class="form-control" name="" placeholder="">

            <span class="input-group-addon"><i class="glyphicon glyphicon-plus"></i></span>

          </div>

        </div>

        <div class="col-sm-3">

          <label>Initial Order Date</label>

          <div class="form-group">

            <input type="text" name="" class="form-control date" name="">

          </div>

        </div>

        <div class="col-sm-3">

          <div class="form-group">

            <label>Transfer Form</label>

            <input type="text" name="" class="form-control" id="">

          </div>

        </div>

        

        <div class="col-sm-3">

          <div class="form-group">

            <label>Scheme Number</label>

            <input type="text" name="" class="form-control" id="" readonly>

          </div>

        </div>

        <div class="col-sm-3">

          <div class="form-group">

            <label>Available Amount</label>

             

          </div>

        </div>

        

        <div class="col-sm-3">

          <div class="form-group">

            <label>Amount in Words</label>

          </div>

        </div>

        <div class="col-sm-12">

        	<h2>Transfer to Scheme</h2>

          <table class="table table-bordered">

            <thead>

              <th>Scheme Name</th>

              <th>Available Amount</th>

              <th>Transfer Amount</th>

              <th>Transfer Amount in Word</th>

              <th>Action</th>

            </thead>

            <tbody id="view_scheme">

              <tr>

                <td>

                  <select class="form-control" id="scheme" name="">

                    <option>salary</option>

                    <option>Pension</option>

                  </select>

                </td>

                <td>

                  by calculation

                </td>

                <td>

                  <input type="text" name="" class="form-control" id="">

                </td>

                <td>
                  amount in word
                </td>

                <td>

                	<button type="button" class="btn btn-primary" id="add_scheme">Add More</button>

                </td>

              </tr>

            </tbody>

          </table>

        </div>

        <div class="col-sm-12">

          <button type="button" class="btn btn-primary">Submit</button>

          <button type="button" class="btn btn-danger">Reset</button>



        </div>

        

      </div>

    </div>

	</div>

</div>

<script type="text/javascript">

  $('#add_scheme').click(function(){

      $("#view_scheme").append('<tr><td><select class="form-control" id="scheme" name=""><option>salary</option><option>Pension</option></select></td><td>by calculation</td><td><input type="text" class="form-control" id="" name=""></td><td>amount in word</td><td><button type="button" class="btn btn-danger" id="remove_scheme">Remove-</button></td></tr>');



  });

  $(document).on('click', '#remove_scheme', function () {

    $(this).closest('tr').remove();

    return false;

});

</script>