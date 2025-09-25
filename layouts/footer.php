 
 <footer id="footer">

    <div class="text-box box">

      <h4 style="color: red">JobSy</h4>
<?php
$sql="SELECT * from tblpages where PageType='contactus'";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
  <ul>
      <li> <i class="fa fa-phone"></i> <strong>+<?php  echo htmlentities($row->MobileNumber );?></strong></li>

                    <li> <i class="fa fa-envelope-o"></i> <strong><?php  echo htmlentities($row->Email);?></strong> </li>

                    <li> <i class="fa fa-globe"></i> <strong><?php  echo htmlentities($row->PageDescription);?></strong> </li>
<?php $cnt=$cnt+1;}} ?></ul>
    </div>

    <div class="box">

      <h4>Liens</h4>

      <ul>

        <li><a href="about.php">A propos</a></li>

        <li><a href="contact.php">Contact</a></li>
        <li><a href="index.php">Accueil</a></li>
<?php if (strlen($_SESSION['jsid']==0)) {?>
        <!-- <li><a href="admin/index.php">Admin</a></li> -->

        <li><a href="my-profile.php">Recruteurs</a></li>

        <li><a href="employers/emp-login.php">Candidats</a></li>
<?php } ?>
        

      </ul>

    </div>

    <div class="box">

      <h4>Categorie d'emploi</h4>

      <ul>
<?php
$sql="SELECT jobCategory,count(jobId) as totaljobs from tbljobs group by jobCategory";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

foreach($results as $row)
{               ?>
        <li><a href="view-categorywise-job.php?viewid=<?php echo htmlentities ($row->jobCategory);?>"><?php  echo htmlentities($row->jobCategory);?></a></li> <?php } ?> 
      </ul>

    </div>


   <hr color="#000" />

  </footer>