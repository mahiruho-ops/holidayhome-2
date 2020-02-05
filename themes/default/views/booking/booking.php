<?php defined('BASEPATH') OR exit('No direct script access allowed');

// echo "<pre>";
// print_r($get_offer_room_type);
// die();
?>
    <?php
    echo form_open(AUTHOR_URL.'offer-condition/update-condition/'.$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    // print_r($get_offer_room_type);
    
    // print_r($room_type_value);
?>
<!-- 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.6/css/bootstrap.min.css" /> -->
    <!-- <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script> -->

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Hotel Booking</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="offer_name">Search Location</label>
                        <div class="input-group">
                            <!-- <input class="typeahead form-control" type="text"> -->
                            <input type="text" name="title" class="form-control" id="title" placeholder="Title">
                              <span class="input-group-btn">
                                <button class="btn btn-primary" type="button"><i class="fa fa-search fa-fw"></i> Search</button>
                              </span>
                        </div>
                        <!-- <div class="input-group">
                           <textarea name="description" class="form-control" placeholder="Description"></textarea>
                        </div> -->
                    </div>
                </div>


                <!-- <div class="col-lg-12">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div> -->
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>



<script type="text/javascript">
    $(document).ready(function(){
        $('#title').autocomplete({
            source: "<?=base_url('Booking_Controller/get_autocomplete')?>",
 
            select: function (event, ui) {
                $('[name="title"]').val(ui.item.label); 
                $('[name="description"]').val(ui.item.description); 
            }
        });

    });
    // $(document).ready(function(){
    //     $( "#title" ).autocomplete({
    //       source: "<?php echo site_url('blog/get_autocomplete/?');?>"
    //     });
    // });
   // $('input.typeahead').typeahead({
   //      source:  function (query, process) {
   //      return $.get('<?= site_url('Booking_Controller/ajaxPro') ?>', { query: query }, function (data) {
   //              console.log(data);
   //              data = $.parseJSON(data);
   //              return process(data);
   //          }); 
   //      }
   //  });
</script>