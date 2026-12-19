<body bgcolor="#fff" leftmargin="0" topmargin="0" marginwidth="0" marginheight="0">
       <title>From ReachOut</title>
      <table align="center" width="700" cellspacing="0" cellpadding="0" style="border: 1px solid #ccc;">
         <tr><td>
              <table width="100%" cellspacing="0" cellpadding="0" >
                  <tr style="background: #f5f5f5;">
                      <td width="20"></td>
                      <td>
                          <table width="100%" cellspacing="0" cellpadding="0">
                              <tr><td height="10"></td></tr>
                              <tr>
                                  <td align="center"><img src="{{config('app.url')}}/mailer/logo.png" style="width:100px">
                              </td>
                              </tr>
                              <tr><td height="20"></td></tr>
                          </table>
                      </td>
                      <td width="20"></td>
                  </tr>
              </table>
          </td></tr>
          
          <tr>
              <td>
                  <table width="100%" cellspacing="0" cellpadding="0">
                      <tr>
                          <td width="40"></td>
                          <td>
                              <table width="100%" cellspacing="0" cellpadding="0">
                                  <tr>
                                      <td height="20"></td>
                                  </tr>
                                 <tr>
                                      <td style="font-family: arial;font-size: 14px;line-height: 20px;"><b>Name:</b>{{$request['name']??''}} </td>
                                  </tr>
                                   <tr>
                                      <td style="font-family: arial;font-size: 14px;line-height: 20px;"><b>Email:</b>{{$request['email']??''}} </td>
                                  </tr>
                                   <tr>
                                      <td style="font-family: arial;font-size: 14px;line-height: 20px;"><b>Message:</b>{{$request['message']??''}} </td>
                                  </tr>
                                  <tr>
                                      <td style="font-family: arial;font-size: 14px;line-height: 20px;"><b>Career:</b>{{$request['menu-851']??''}} </td>
                                  </tr>
                                   
                                  <tr>
                                      <td height="10"></td>
                                  </tr>
                              </table>
                          </td>
                          <td width="70"></td>
                      </tr>
                  </table>
              </td>
          </tr>
           <tr>
            <td bgcolor="#2f3472" valign="middle" align="center">
               <table width="96%" cellpadding="0" cellspacing="0">
                  <tr>
                     <td align="left" height="35" style="font-size: 12px; font-family: Arial, Helvetica, sans-serif;color: #fff;">Copyright 2023 MITS. All Rights Reserved</td>
                        <td align="right" width="20" style="vertical-align: bottom;"><a href="https://www.facebook.com/JUITAlumniCell/" target="_blank"><img src="{{asset('images/face-ic.png')}}" alt=""></a></td>
                     <td width="10"></td>
                     <td align="right" width="20" style="vertical-align: bottom;"><a href="https://www.linkedin.com/company/juit-alumni-cell" target="_blank"><img src="{{asset('images/linkd-ic.png')}}" alt=""></a></td>
                     <td width="10"></td>
                     <td align="right" width="20" style="vertical-align: bottom;"><a href="https://juit.almaconnect.com/contributions/sneak_peek" target="_blank"><img src="{{asset('images/alma-connect.png')}}" alt=""></a></td>
                     <td width="10"></td>
                     <td align="right" width="20" style="vertical-align: bottom;"><a href="https://www.instagram.com/juit_alumni_cell/?igshid=140i4gu9574d1" target="_blank"><img src="{{asset('images/instagram.png')}}" alt=""></a></td>
                    <td width="10"></td>
                     <td align="right" width="20" style="vertical-align: bottom;"><a href="https://www.youtube.com/channel/UCdlxY8Cj-WXzJPoEba7q_ZQ" target="_blank"><img src="{{asset('images/youtub.png')}}" alt="" style="border-radius:5px;"></a></td>
                    <td width="10"></td>
                     <td align="right" width="20" style="vertical-align: bottom;"><a href="https://accounts.google.com/signin/v2/identifier?flowName=GlifWebSignIn&flowEntry=ServiceLogin" target="_blank"><img src="{{asset('images/gplus-ic.png')}}" alt=""></a></td>
                     <!--<td align="right" style="font-size: 12px;"><a href="#" style="font-family: Arial, Helvetica, sans-serif;color: #fff;text-decoration: none;">Advertise with us</a></td>-->
                  </tr>
               </table>
            </td>
         </tr>
          
          
      </table>
   </body>