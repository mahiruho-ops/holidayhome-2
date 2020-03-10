<!-- ffdsdsd -->
<?php
// echo "<pre>";
// print_r($booking);
// die();
//     die($booking->hotel_name);
?>
<section class="dynamic-inner">
    <div class="container">
        <?php
            if($error){
                echo $error;
            }
            if($msg){
                echo $msg;
            }
        ?>

        <!-- <table class="table table-responsive table-bordered">
            <thead>
                <tr>
                    <th>Hotel Name</th>
                    <th>Check-in Date</th>
                    <th>Check-out Date</th>
                    <th>Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach ($booking as $key => $value) {
                ?>
                <tr>
                    <td><?=$value->hotel_name?></td>
                    <td><?=$this->sma->hrld($value->from_date)?></td>
                    <td><?=$this->sma->hrld($value->to_date)?></td>
                    <td><?=$value->gross_amount?></td>
                    <td><a href="<?=base_url('viewBooking/'.$this->helper->encrypt_sha1($value->booking_id))?>" class="btn btn-primary" role="button">View Details</a></td>
                </tr>
                <?php
                    }
                ?>
            </tbody>
        </table> -->
        <?php
            foreach ($booking as $key => $value) {
        ?>
        <div class="panel panel-default">
            <div class="panel-heading">
                <!-- <h2 class="blue"> -->
                <?="{$this->sma->hrsd($value->from_date)} to {$this->sma->hrsd($value->to_date)} |  $value->hotel_name"?>
                <!-- </h2> -->
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-4">
                        <?=$value->hotel_name?>
                        <address>
                            <?=$value->addrs?><br>
                            <?=$value->DistrictName . ", " .  $value->StateName . ", Pin - " . $value->pin_code?><br>
                            <abbr title="Phone">P:</abbr> <?=$value->contact?>
                        </address>
                    </div>
                    <div class="col-sm-4">
                        Booking Amount : <?=$value->gross_amount?>
                    </div>
                    <?php
                    //    $this->data['booking']=$this->Booking_Model->get_booking_detail($this->helper->decrypt_sha1($id));
                       $booking_detail = $this->Booking_Model->get_booking_detail($value->booking_id);
                       $success_room_detail=$this->Booking_Model->getBookedRoomByBookingId($value->booking_id);
                       $canceled_room_detail=$this->Booking_Model->getCanceledRoomByBookingId($value->booking_id);
                       $success_payment_detail=$this->Payment_Model->getSuccessfullPaymentDetail($value->booking_id);
                       $failed_payment_detail=$this->Payment_Model->getFailedPaymentDetail($value->booking_id);
                       $booked_for=$this->site->getUser($booking_detail->user_id);
                       $hotel=$this->Booking_Model->get_hotel_details($booking_detail->hotel_id,1);
                       $hotel_images=$this->Booking_Model->hotel_images($booking_detail->hotel_id);
                       print_r($booking_detail);
                       
                    ?>
                    <div class="col-sm-4">
                    <button type="button" class="btn btn-info" data-toggle="collapse" data-target="#demo">View Details</button>
                    </div>
                    <div id="demo" class="collapse col-sm-12">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                        sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
                        quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                    </div>
                </div>


            </div>
        </div>
        <?php
            }
        ?>
    </div>
</section>
</div>
<style>

</style>