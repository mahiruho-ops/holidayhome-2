<?php
	echo form_open('admin/booking/startpayment');
	$is_management = false;
	foreach ($booking_data['room'] as $room_category_id => &$room_category) {
		if(count($room_category['room_id']) > 0)
		{
			foreach ($room_category['room_id'] as $selected_rooms) {
				$selected_rooms_array = explode('_', $selected_rooms);
				if(count($selected_rooms_array) > 2)
				{
					if($selected_rooms_array[2] == 'true')
					{
						$is_management = true;
					}
					$room_category['room_no'][] = $selected_rooms_array[1];
					$room_category['room_ids'][] = $selected_rooms_array[0];
				}
			}
		}
	}
	//var_dump($booking_data);
	echo form_hidden($booking_data,true);
	$goForApproval = false;
	if($is_management || $booking_data['booking_type'] == 'inspection' || $booking_data['payment_mode'] == 'cash')
	{
		$goForApproval = true;
	}
	echo form_hidden('management_room',$is_management);
	//var_dump($booking_data,$booking_data['room'],$is_management,$goForApproval);
?>

<div class="box">
	<div class="box-header">
		<!-- <h2 class="blue">Final Review</h2> -->
		<h2 class="blue"><i class="fa-fw fa fa-hotel"></i><?="{$booking_data['hotel_detail']['hotel_name']} | {$this->sma->hrsd($booking_data['checkin_date'])} - {$this->sma->hrsd($booking_data['checkout_date'])}"?></h2>
	</div>
	<div class="box-content">
		<?php //var_dump($booking_data)?>
		<div class="row">
			<div class="col-md-6">
                
                <div class="row">
                    <div class="col-md-2">
                        <img class="img-thumbnail" src = "<?=base_url('assets/uploads/hotel_image/').$booking_data['hotel_images'][0]['image']?>"/>
                    </div>
                    <div class="col-md-10">
                        <h3 class="header"><?=$booking_data['hotel_detail']['hotel_name']?></h3>
                        <address>
                            <?=$booking_data['hotel_detail']['addrs']?><br>
                            <?=$booking_data['hotel_detail']['cityName'] . ", " .  $booking_data['hotel_detail']['stateName'] . ", Pin - " . $booking_data['hotel_detail']['pin_code']?><br>
                            <abbr title="Phone">P:</abbr> <?=$booking_data['hotel_detail']['contact']?>
                        </address>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <?php $this->load->view($this->theme . 'customer',array('user_dtl'=>(object)$booking_data['user']))?>
                
                
            </div>
            <div class="col-md-12">
            	<table class="table table-responsive">
                    <tbody>
                        <tr>
                            <td colspan="4" class="text-right">Booking type &nbsp;&nbsp;: </td>
                            <td class="text-right">
                            	<?=strtoupper($booking_data['booking_type'])?>
                            </td>
                        </tr>
                    
                    
                        <tr>
                            <th>Room Category</th>                
                            <th>Room No</th>
                            <th class="text-right">Rate/night</th>
                            <th class="text-right">GST(%)</th>
                            <th class="text-right">Cost</th>
                        </tr>
                        
                        <?php
                            $room_data = array();
                        	foreach($booking_data['room'] as $categoy_key => $category)
                        	{
                                $room_data[$categoy_key]['room_id'] = $category['room_id'];
                    		?>
                    		<tr>
                    			<td><?="{$category['categoryname']} X {$category['room_count']}"?>
                    			<td>
                    				<?=join(',',$category['room_no'])?>
                    			</td>
                    			<td class="text-right"><?=$this->sma->formatMoney($category['rate'])?></td>
                                <td class="text-right"><?="{$this->sma->formatMoney($category['gst_value'])}({$category['gst_rate']}%)"?></td>
                    			<td class="text-right"><?=$this->sma->formatMoney($category['cost'])?></td>
                    		</tr>
                    		<?php
                        	}
                        ?>
                        
                        <tr>
                            <td colspan="4" class="text-right">Room cost&nbsp;&nbsp;:</td>
                            <td id="total_room_price" class="text-right">
                            	<?=$this->sma->formatMoney($booking_data['all_room_price'])?>
                            </td>
                        </tr>
                        <tr class="hide">
                            <td colspan="4" class="text-right">
                                Coupon
                            </td>
                            
                            <td  class="text-right">
                                <?=$this->sma->formatMoney($booking_data['coupon_discount_amount'])?>
                            </td>
                        </tr>
                        
                        <tr>
                            <td colspan="4" class="text-right">
                                GST &nbsp;&nbsp;:
                            </td>
                            <td class="text-right">
                                <span id="gst_charge"><?=$this->sma->formatMoney($booking_data['gst_price'])?></span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-right">
                               Extra charges &nbsp;&nbsp;:
                            </td>
                            
                            <td class="text-right">
                                <?=$this->sma->formatMoney($booking_data['total_tax_charge'])?>
                            </td>
                        </tr>
                        
                        
                        <tr>
                            <td colspan="4" class="text-right">
                                Bill amount &nbsp;&nbsp;:
                               
                            </td>
                            <td id="bill_amount_td" class="text-right"><?=$this->sma->formatMoney($booking_data['bill_amount'])?></td>
                            
                        </tr>
                        <tr>
                            <td colspan="4" class="text-right">
                                Caution Money &nbsp;&nbsp;:
                            </td>
                            <td class="text-right">
                                
                                <?=$this->sma->formatMoney($booking_data['sd'])?>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="4" class="text-right">
                                Additional discount &nbsp;&nbsp;:
                            </td>
                            <td class="text-right">
                                <?=$this->sma->formatMoney($booking_data['additional_discount'])?>
                                
                            </td>
                        </tr>
                        
                        <tr>
                            <td colspan="4" class="text-right">Net Payable Amount &nbsp;&nbsp;:</td>
                            <td class="text-right">
                                <?=$this->sma->formatMoney($booking_data['gross_amount'])?>
                                
                            </td>
                        </tr>

                        
                        <tr>
                            <td colspan="4" class="text-right">Payment mode &nbsp;&nbsp; :</td>
                            <td class="text-right">
                                <?=strtoupper($booking_data['booking_type'] == 'inspection' ? "NA" : ($booking_data['payment_mode'] ? $booking_data['payment_mode'] : 'Cash'))?>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-right">Mobile number &nbsp;&nbsp; :</td>
                            <td class="text-right">
                                <?=$booking_data['sms_mobile']?>
                            </td>
                        </tr>
                        <?php
                        	if(!$goForApproval)
                        	{
                        	?>
                        	<tr id="link_email_tr">
	                            <td colspan="4" class="text-right">Email address &nbsp;&nbsp; :</td>
	                            <td class="text-right">
                                    <?=$booking_data['user']['email']?>
	                                
	                            </td>
	                        </tr>
                        	<?php
                        	}
                        ?>
                        
                    </tbody>
                </table>
            </div>
            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            Guest Detail
                        </h4>
                    </div>
                    <div class="panel-body">
                        <h3 class="header">
                            <?=$booking_data['kyc']['name']?>
                        </h3>
                        <p><strong><?=$booking_data['kyc']['document_type']?>: </strong><?=$booking_data['kyc']['document_no']?></p>
                        <address>
                            <?=$booking_data['kyc']['address']?><br>
                            <abbr title="Phone">P:</abbr> <?=$booking_data['kyc']['contact']?>
                        </address>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            Emergency Contact
                        </h4>
                    </div>
                    <div class="panel-body">
                        <h3 class="header">
                            <?=$booking_data['emergency_contact']?>
                        </h3>
                        
                        <address>
                            
                            <abbr title="Phone">P:</abbr> <?=$booking_data['emergency_contact_no']?>
                        </address>
                    </div>
                </div>
            </div>
            <div class="col-md-12 clearfix">
            	<?php
            		if($goForApproval)
            		{
        			?>
    				<button class="pull-right btn btn-warning" type="submit" formaction="<?=base_url('admin/booking/generate_approval_request')?>">Send for approval</button>
        			<?php
            		}else
            		{
        			?>

        			<button class="pull-right btn btn-success" type="submit">Send Payment Link</button>
        			<?php
            		}
            	?>
                <?php
                    $booking_data['kyc']['address'] = trim($booking_data['kyc']['address']);
                    $step1_data = array(
                        'room' => $room_data,
                        'pm'=> $booking_data['payment_mode'],
                        'sm'=> $booking_data['sms_mobile'],
                        'kyc'=>$booking_data['kyc'],
                        'ec'=>$booking_data['emergency_contact'],
                        'ecn'=>$booking_data['emergency_contact_no'],
                        'bt'=>$booking_data['booking_type'],
                        'le'=>$booking_data['link_email']
                    );
                    //var_dump($step1_data);
                  //  echo http_build_query($step1_data);

                ?>
            	<a href='<?=base_url("admin/booking/step1?".$back_path."&".http_build_query($step1_data))?>' class="pull-left btn btn-primary">Back</a>
            </div>
		</div>
	</div>
</div>
<?php
	echo form_close();
?>