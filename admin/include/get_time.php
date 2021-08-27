      <?php
        $datt = date('m/d/Y h:i:s a', time());
        $dat = new DateTime($datt);
        $da = new DateTime($data['receivedOn']);
        $in = $dat->diff($da);

        $year = $in->format('%y');
        $mon = $in->format('%m');
        
        $date = date('Y-m-d',strtotime($data['receivedOn']));

        $day = $in->format('%a');
        $hour = $in->format('%h');
        $min = $in->format('%i');
        $sec = $in->format('%s');

        if($year=='0')
        {
          if($mon=='0')
          {
            if($day=='0')
            {
              if($hour=='0')
              {
                if($min=='0')
                {
                  echo $sec.' sec ago';
                }
                else
                {
                  echo $min.' min ago';
                }
              }
              else
              {
                echo $hour.' hours ago';
              }
            }
            else
            {
              echo $day.' days ago';
            }
          }
          else
          {
            echo $date.' ('.$mon.' months ago)';
          }
        }
        else
        {
          echo $date.' ('.$year.' year ago)';
        }
      ?>
