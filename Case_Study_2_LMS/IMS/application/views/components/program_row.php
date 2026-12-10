
                      <td>
                        <select class="form-control" id='income_head' name="income_head_id" >
                       <option>Select Income Head</option>
						<?php 
                        foreach($income_head as $each)
                { 
				?>
                <option value="<?php echo $each['id']; ?>">
				         <?php echo $each['name']; ?></option>
                         <?php
				 }
                         ?>
				</select>
                      </td>
                      <td>
                         <select class="form-control" id='payment' name="payment_period_in_month" >
                       <option>Select Payment Period</option>
						<?php 
                        foreach($payment as $each)
                { 
				?>
                <option value="<?php echo $each['id']; ?>">
				         <?php echo $each['payment_period_in_month']; ?></option>';
                         <?php
				 }
                         ?>
				</select>
                      </td>
                      <td>
                      	<input type="text" class="form-control" name="amount_period" placeholder="" size="10">
                      </td>
                      <td>
                        <select class="form-control" name="fee_due_after">
                        	<option>Select Duration</option>
                            <option>1 Month</option>
                            <option>2 Month</option>
                            <option>3 Month</option>
                            <option>4 Month</option>
                            <option>5 Month</option>
                            <option>6 Month</option>
                            <option>7 Month</option>
                            <option>8 Month</option>
                            <option>9 Month</option>
                            <option>10 Month</option>
                            <option>11 Month</option>
                            <option>12 Month</option>
                        </select>
                      </td>
                      
              
