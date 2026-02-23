<?php
$activeTab = isset($_GET['tab'])?$_GET['tab']:'';

$page = isset($_GET['pgn'])?intval($_GET['pgn']):0; 
$category = isset($_GET['cat'])?$_GET['cat']:'';
$urlStr = '';
$limit = 10;
?>

<section class="hero">
    <?php include("includes/header.php");?>
    <div class="sub-hd-text-wrp">
        <div class="container">
            <div class="row">
                <h1>Patient Education</h1>
            </div>
        </div>
    </div>
</section>

<section class="about-inner book-appointment-div">
    <div class="top-nav">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="main hList inactive">
                        <div class="tab active">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/spinal-con-hover.svg" alt="">
                                    Spinal Conditions
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/surgeries-icn-hover.svg" alt="">
                                    Surgery Handbook
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/faq-icn-hover.svg" alt="">
                                    FAQ
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/blog-3-hover.svg" alt="">
                                    Blogs
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/guide-icn-hover.svg" alt="">
                                    Pain Management
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/recommend-icn-hover.svg" alt="">
                                    We Recommend
                                </div>
                            </span>
                        </div>
                        <div class="tab">
                            <span>
                                <div class="nav-item">
                                    <img src="<?php echo $assetUrl?>images/icns/hand-book-hover.svg" alt="">
                                    Injection book
                                </div>
                            </span>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <div class="container scroller">
        <div class="row">
            <div class="">
                <div class="about-content">
                    <div id="about_content">
                        <section id="grid_wrapper" class="init">
                            <card class="col-lg-3">
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/spinal-con.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/spinal-con-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Spinal Conditions </h2>
                                            <p>Comprehensive care for spinal conditions, improving mobility, and relieving pain...</p>
                                            <span class="btn" id="spinal-conditions">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/surgeries-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/surgeries-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Surgery Handbook</h2>
                                            <p>Seamlessly integrate with your electronic health records.. </p>
                                            <span class="btn" id="surgery">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/faq-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/faq-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>FAQ</h2>
                                            <p>We accept a comprehensive list of insurance providers.. </p>
                                            <span class="btn" id="faq">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/blog-3.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/blog-3-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Blogs</h2>
                                            <p>At S3 Spine Center, we understand that circumstances may.. </p>
                                            <span class="btn" id="blogs">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/guide-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/guide-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Pain Management Guide</h2>
                                            <p>Comprehensive pain management with medical, physical, lifestyle strategies...</p>
                                            <span class="btn" id="pain-procedure">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/recommend-icn.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/recommend-icn-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Braces We Recommend</h2>
                                            <p>Picture Archiving And Communication System (PACS).. </p>
                                            <span class="btn" id="nonsurgical-treatments">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                            <card>
                                <div>
                                    <span>
                                        <div class="box-inner">
                                            <div class="box-icon">
                                                <span class="normal">
                                                    <img src="<?php echo $assetUrl?>images/icns/hand-book.svg" alt="" >
                                                </span>
                                                <span class="hover">
                                                    <img src="<?php echo $assetUrl?>images/icns/hand-book-hover.svg" alt="" >
                                                </span>
                                            </div>
                                            <h2>Injection Handbook</h2>
                                            <p>Detailed handbook on injection techniques, safety, and effective pain relief.</p>
                                            <span class="btn" id="physical-therapy">View More</span>
                                        </div>
                                    </span>
                                </div>
                            </card>
                        </section>
                    </div>
                    
                    <div id="content_wrapper" class="inactive">
                        <!--<button class="close">X</button>-->
                        <div class="content">
                            <!-- Spinal Conditions : Start -->
                            <section>
                                <div class="doctor-box mt-5">
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <h2>Spinal Conditions</h2>
                                            <p>This page is under construction. Please check back later</p>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- Spinal Conditions : End -->
                            <!-- Surgery Handbook : Start -->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-lg-12 mt-5">
                                                <div class="text-img-box p-4">
                                                    <h2 class="mb-3">Surgery Handbook</h2>
                                                    <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#download-pop" data-type="surgery" class="rounded-btn"> Download Handbook <i class="bi bi-arrow-right-short"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- Surgery Handbook : End -->
                            <!-- FAQ : Start -->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex align-items-center mt-5">
                                            <?php
                                            $getEduFaq = $db->get('faq', array('type'=>'patient-education', '#all'=>1, '#srt'=>'srt asc')); 
                                            if(!empty($getEduFaq->data)){
                                                ?>
                                                <h2>FAQ</h2>

                                                <div class="accordion" id="accordionExample">
                                                    <?php
                                                    foreach($getEduFaq->data as $i=>$faq){
                                                        ?>
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header">
                                                            <button class="accordion-button <?php echo $i!=0?'collapsed':''?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $i?>" aria-expanded="true" aria-controls="collapse<?php echo $i?>">
                                                                <?php echo $faq->srt?>. <?php echo $faq->title?>
                                                            </button>
                                                            </h2>
                                                            <div id="collapse<?php echo $i?>" class="accordion-collapse collapse <?php echo $i==0?'show':''?>" data-bs-parent="#accordionExample">
                                                                <div class="accordion-body">
                                                                    <?php echo $faq->description?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                </div>
                                                <?php
                                            }else{
                                                ?>
                                                <h2>FAQ</h2>
                                                <p>This section is under construction. Please check back later</p>
                                                <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- FAQ : End -->
                            <!-- Blog : Start -->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex  mt-5">
                                            <h2 class="mb-4">Blog</h2>
                                            <!-- Blog Section : Start -->
                                            <div class="col-lg-8">
                                                <?php
                                                $blogData = array('#join'=>'join blog as b on b.pageid=p.id', 'p.type'=>'blog', 'b.type'=>'patient', '#all'=>1, '#srt'=>'p.id desc', '#limit'=>$limit, '#page'=>$page);
                                                if($category!=''){
                                                    $getCat = $db->get('blogcategories', array('slug'=>$category));
                                                    $blogData['#cus'] = 'p.id in (select pageid from blogaddcate where catid='.$getCat->id.')' ; 
                                                }
                                                $getBlog = $db->get('[pages=p]', $blogData, 'p.slug, p.heading, b.date, b.description, b.image');
                                                if(!empty($getBlog->data)){
                                                    foreach($getBlog->data as $i=>$blg){
                                                        ?>
                                                        <div class="blog-box <?php echo $i!=0?'mt-4':''?>"> 
                                                            <div>
                                                                <img src="uploads/blogs/<?php echo $blg->image?>" class="img-fluid">
                                                            </div>
                                                            <h4 class="mt-3"><?php echo date('M d, Y', strtotime($blg->date))?></h4>
                                                            <h3><?php echo $blg->heading?></h3>
                                                            <div><?php echo $site->more($blg->description, 280)?></div>
                                                            <div class="mt-3">
                                                                <a href="<?php echo $blg->slug?>/" class="rounded-btn">Read More</a>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                }else{
                                                    ?>
                                                    <div class="blog-box">Nothing to show....</div>
                                                    <?php
                                                }
                                                ?>
                                                <!-- Pagination Section : Start -->
                                                <div class="col-lg-12 d-flex align-items-center justify-content-center mt-5">
                                                    <div class="pagination">
                                                        <?php 
                                                        $site->pagination(array('total'=>$getBlog->pages, 'current'=>$page, 'link'=>'patient-education/?pgn=%s&tab=blogs&cat='.$category, 'args'=>array('class'=>'pagination justify-content-center'), 'aclass'=>'page-link', 'liclass'=>'page-item'));
                                                        ?>
                                                    </div>
                                                </div>
                                                <!-- Pagination Section : End -->
                                            </div>
                                            <!-- Blog Section : End -->

                                            <!-- Sidebar Section : Start -->
                                            <div class="col-lg-4">
                                                <!-- Latest Blog Section : Start -->
                                                <?php
                                                $latestBlog = $db->get('[pages=p]', array('#join'=>'join blog as b on b.pageid=p.id', 'p.type'=>'blog', 'b.type'=>'patient', '#all'=>1, '#srt'=>'p.id desc', '#limit'=>5), 'p.slug, p.heading');
                                                if(!empty($latestBlog->data)){
                                                    ?>
                                                    <div class="blog-post-box border-bottom"> 
                                                        <h3>Recent Posts</h3>
                                                        <ul>
                                                            <?php
                                                            foreach($latestBlog->data as $latblg){
                                                                ?>
                                                                <li><i class="fa fa-caret-right" aria-hidden="true"></i>
                                                                    <a href="<?php echo $latblg->slug?>/"><?php echo $latblg->heading?></a>
                                                                </li>
                                                                <?php
                                                            }
                                                            ?>
                                                        </ul>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                                <!-- Latest Blog Section : End -->
    
                                                <!-- Blog Category Section : Start -->
                                                <?php
                                                $blogCategory = $db->get('blogcategories', array('#all'=>1, '#srt'=>'category asc'), 'slug, category');
                                                if(!empty($blogCategory->data)){
                                                    ?>
                                                    <div class="blog-post-box mt-3"> 
                                                        <h3>Blog Categories</h3>
                                                        <ul>
                                                            <!--<li><i class="fa fa-caret-right" aria-hidden="true"></i>
                                                                <a href="patient-education/?tab=blogs">All</a>
                                                            </li>-->
                                                            <?php
                                                            foreach($blogCategory->data as $blgcat){
                                                                ?>
                                                                <li><i class="fa fa-caret-right" aria-hidden="true"></i>
                                                                    <a href="patient-education/?tab=blogs&cat=<?php echo $blgcat->slug?>"><?php echo $blgcat->category?></a>
                                                                </li>
                                                                <?php
                                                            }
                                                            ?>
                                                        </ul>
                                                    </div>
                                                    <?php
                                                }
                                                ?>
                                                <!-- Blog Category Section : End -->
                                            </div>
                                            <!-- Sidebar Section : End -->
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- Blog : End -->
                            <!-- Pain Management Guide For Patient : Start -->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-lg-12 col-12 text-img-box p-4 mt-5 pain-manage-div">
                                                <div class="text">
                                                    <h2>Pain Management Guide For Patient</h2>
                                                    <p>Effective pain management is crucial for enhancing the quality of life for patients suffering from spine-related issues. This guide provides an overview of various pain management strategies, helping patients understand their options and work with their healthcare providers to find the best approach for their needs.</p>
                                                    
                                                    <h3 class="mb-0 mt-2">Understanding Pain Management</h3>
                                                    <p >Pain management encompasses a range of treatments and practices designed to reduce discomfort and improve physical function. It can involve medication, physical therapy, lifestyle changes, and, in some cases, surgical intervention. The goal is to control pain so patients can maintain an active and fulfilling life.</p>

                                                    <h3>Types of Pain Management</h3>
                                                    <h4  class="mt-3">1. Medications</h4>
                                                    <ul>
                                                        <li>Over-the-Counter (OTC) Pain Relievers: Medications such as acetaminophen (Tylenol) and non steroidal anti-inflammatory drugs (NSAIDs) like ibuprofen (Advil, Motrin) can help reduce pain and inflammation.</li>
                                                        <li>Prescription Medications: For more severe pain, doctors may prescribe stronger medications such as opioids, muscle relaxants, or antidepressants which also have pain-relieving properties.</li>
                                                    </ul>

                                                    <h4 class="mt-3">2. Physical Therapy</h4>
                                                    <ul>
                                                        <li>Exercise: Customized exercise programs can help strengthen the muscles supporting the spine, improve flexibility, and reduce pain.</li>
                                                        <li>Manual Therapy: Techniques such as massage and spinal manipulation can alleviate pain by improving blood flow and reducing muscle tension.</li>
                                                        <li>Modalities: Use of heat, cold, ultrasound, and electrical stimulation can provide temporary pain relief and reduce inflammation.</li>
                                                    </ul>

                                                    <h4 class="mt-3">3. Interventional Pain Management</h4>
                                                    <ul>
                                                        <li>Injections: Corticosteroid injections, nerve blocks, and epidural steroid injections can deliver powerful anti-inflammatory medication directly to the source of pain.</li>
                                                        <li>Radiofrequency Ablation (RFA): This procedure uses heat to destroy nerve fibers that carry pain signals, providing long-term pain relief.</li>
                                                        <li>Neuromodulation: Techniques such as spinal cord stimulation involve the use of electrical signals to disrupt pain signals before they reach the brain.</li>
                                                    </ul>

                                                    <h4 class="mt-3">4. Lifestyle Modifications</h4>
                                                    <ul>
                                                        <li>Healthy Diet: Maintaining a balanced diet can help manage weight and reduce stresson the spine.</li>
                                                        <li>Regular Exercise: Incorporating low-impact exercises such as swimming, walking, and yoga can improve overall physical health and reduce pain.</li>
                                                        <li>Posture and Ergonomics: Proper posture and ergonomic adjustments at work and home can prevent and alleviate back pain.</li>
                                                    </ul>

                                                    <h4 class="mt-3">5. Alternative Therapies</h4>
                                                    <ul>
                                                        <li>Acupuncture: This traditional Chinese medicine technique involves inserting thin needles into specific points on the body to relieve pain.</li>
                                                        <li>Chiropractic Care: Chiropractic adjustments can help align the spine and reduce pain.</li>
                                                        <li>Mind-Body Techniques: Practices such as mindfulness, meditation, and biofeedbackcan help manage pain by altering the way patients perceive and react to it.</li>
                                                    </ul>

                                                    <h3>Steps to Effective Pain Management</h3>
                                                    <h4 class="mt-3">1. Assessment and Diagnosis</h4>
                                                        
                                                    <ul>
                                                        <li>Work with your healthcare provider to accurately diagnose the cause of your pain through physical examination, imaging tests, and other diagnostic tools.</li>
                                                    </ul>

                                                    <h4>2. Developing a Pain Management Plan</h4>
                                                    <ul>
                                                        <li>Collaborate with your doctor to create a personalized pain management plan thataddresses your specific needs and goals.</li>
                                                    </ul>

                                                    <h4>3. Implementing the Plan</h4>
                                                    <ul>
                                                        <li>Follow your treatment plan consistently, including taking medications as prescribed, attending physical therapy sessions, and making recommended lifestyle changes.</li>
                                                    </ul>

                                                    <h4>4. Monitoring and Adjusting</h4>
                                                    <ul>
                                                        <li>Regularly review your pain management plan with your healthcare provider to assess its effectiveness and make necessary adjustments.</li>
                                                    </ul>

                                                    <h4>5. Support and Education</h4>
                                                    <ul>
                                                        <li>Stay informed about your condition and treatment options. Join support groups, attend educational sessions, and engage with resources provided by your health care team.</li>
                                                    </ul>

                                                    <h3>Contact Information</h3>
                                                    <b>For more detailed information or to schedule an appointment, please contact:</b>

                                                    <h4 class="mt-3">Chesterfield S.P.I.N.E Center</h4>
                                                    <p>16216 Baxter Road, Clarkson Executive Building, Suite 110, Chesterfield, MO 63017</p>

                                                    <h4>Frontenac S.P.I.N.ECenter</h4>
                                                    <P>10435 Clayton Road, Suite 120, St Louis, MO 63131</P>
                                                    <p>Phone: 314-557-DISC, 618-41S-PINE</p>
                                                    <p>Email: <a href="mailto:dr.amit@onlinespinecare.com" target="_blank">dr.amit@onlinespinecare.com</a></p>
                                                    <p>Visit our website: <a href="https://onlinespinecare.com" target="_blank"> onlinespinecare.com </a></p>

                                                    <p>By following this guide and working closely with your healthcare provider, you can effectively manage your pain and improve your overall quality of life</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- Pain Management Guide For Patient : End -->
                            <!-- Braces We Recommend : Start -->
                            <section>
                                <div class="text-img-box">
                                    <div class="container">
                                        <div class="row d-flex align-items-center mt-5 pain-manage-div">
                                            <div class="col-lg-12 col-12">
                                                <div class="text">
                                                    <h2>Braces We Recommend</h2>

                                                    <h4>1. Cervical Collar</h4>
                                                    <ul>
                                                        <li>Soft cervical collar: neck pain, muscle pain, whiplash.</li>
                                                        <li>Rigid cervical collar: Post-operative support, cervical spine fractures, moderate to server neck pain</li>
                                                    </ul>

                                                    <h4>2. Thoracolumbosacral Orthosis (TLSO)</h4>
                                                    <ul>
                                                        <li>Standard TSLO Brace: Post-surgical recovery, scoliosis, fractures, spinal deformities</li>
                                                        <li>Custom Molded TLSO:  Severe scoliosis. Kyphosis, post-operatives tabilization.</li>
                                                    </ul>

                                                    <h4>3. Lumbar braces</h4>
                                                    <ul>
                                                        <li>Soft: Minor lumbar injuries, lower back pain, muscle strain.</li>
                                                        <li>Rigid: Herniated discs, spinal stenosis, post-surgical support, moderate to severe lumbar injuries.</li>
                                                    </ul>

                                                    <h4>4. Sacral braces</h4>
                                                    <ul>
                                                        <li>Sacroiliac brace: sacroiliac joint dysfunction, pregnancy-related pelvic pain, lower back pain, lower back pain.</li>
                                                    </ul>

                                                    <h4>5. Scoliosis braces</h4>
                                                    <ul>
                                                        <li>Boston brace: scoliosis in adolescent and children</li>
                                                        <li>Milwaukee brace: high thoracic scoliosis, severe spinal curvatures.</li>
                                                    </ul>

                                                    <h4>6. Kyphosis braces:  Scheuermann’s  disease, postural kyphosis, osteoporosis-related kyphosis</h4>

                                                    <h4>7. Post-surgical braces</h4>
                                                    <ul>
                                                        <li>Custom fit post operative spinal orthoses:  spinal fusion, discectomy, post-operative recovery.</li>
                                                        </ul>
                                                        <h4>Fracture braces</h4>
                                                        <ul>
                                                        <li>Jewett Hyperextension brace: stable spinal fractures, compression fractures.</li>
                                                        <li>Cruciform Anterior Spinal Hyperextension(CASH) brace: Thoracolumbar spinal fracture, osteoporosis related fractures.</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- Braces We Recommend : End -->
                            <!-- Spine Injection Handbook : Start -->
                            <section>
                                <div class="">
                                    <div class="container">
                                        <div class="row mt-5 pain-manage-div text-img-box p-4">

                                            <div class="col-lg-12">
                                                <h2>Spine Injection Handbook</h2>
                                                <p>The Spine Injection Handbook is designed as a comprehensive guide for both health care providers and patients, detailing the various types of spine injections available, their purposes, procedures, benefits, and potential risks. This handbook aims to provide clear and concise information to enhance understanding, ensure safety, and improve patient outcomes.</p>
                                                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#download-pop" data-type="injection" class="btn rounded-btn">Download <i class="bi bi-download ms-2"></i></a>
                                            </div>

                                            <div class="col-lg-12 mb-4 mt-4">
                                                <h3>Chapter 1: Overview of Spine Injections</h3>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Purpose of Spine Injections:</h4>
                                                <ul>
                                                    <li>Pain relief</li>
                                                    <li>Diagnostic purposes</li>
                                                    <li>Inflammation reduction</li>
                                                    <li>Functional improvement</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Common Conditions Treated:</h4>
                                                <ul>
                                                    <li>Herniated discs</li>
                                                    <li>Spinal stenosis</li>
                                                    <li>Sciatica</li>
                                                    <li>Facet joint pain</li>
                                                    <li>Degenerative disc disease</li>
                                                </ul>
                                            </div>

                                            <div class="col-lg-12 mb-4">
                                                <h3>Chapter 2: Types of Spine Injections</h3>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Epidural Steroid Injections (ESI)</h4>
                                                <ul>
                                                    <li>Purpose: Reduces inflammation and pain relief.</li>
                                                    <li>Procedure: Injection of corticosteroids into the epidural space.</li>
                                                    <li>Indications: Herniated discs, spinal stenosis, sciatica.</li>
                                                    <li>Risks: Infection, bleeding, nerve damage.</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>FacetJoint Injections</h4>
                                                <ul>
                                                    <li>Purpose: Pain relief and diagnostic tool.</li>
                                                    <li>Procedure: Injection of a steroid and anesthetic into the facet joint</li>
                                                    <li>Indications: Facet joint pain, arthritis</li>
                                                    <li>Risks: Infection, allergic reaction, temporary increase in pain</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Sacroiliac Joint Injections</h4>
                                                <ul>
                                                    <li>Purpose: Pain relief and diagnostic purposes.</li>
                                                    <li>Procedure: Injection of steroids and anesthetic into the 
                                                        sacroiliac joint.</li>
                                                    <li>Indications: Sacroiliac joint dysfunction, lower back pain.</li>
                                                    <li>Risks: Infection, bleeding, allergic reactions.</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4> Nerve Root Blocks</h4>
                                                <ul>
                                                    <li>Purpose: Diagnostic tool and pain relief.</li>
                                                    <li>Procedure: Injection of anesthetic and steroid near a specific nerve root.</li>
                                                    <li>Indications: Radicular pain, herniated discs.</li>
                                                    <li>Risks: Infection, nerve damage, temporary increase in pain.</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4> Trigger Point Injections</h4>
                                                <ul>
                                                    <li>Purpose: Relief of muscle pain and spasms.</li>
                                                    <li>Procedure: Injection of anesthetic or saline into trigger points.</li>
                                                    <li>Indications: Myofascial pain syndrome, muscle spasms.</li>
                                                    <li>Risks: Infection, bleeding, pain at the injection site.</li>
                                                </ul>
                                            </div>

                                            <div class="col-lg-12 mb-4">
                                                <h3>Chapter 3: Pre-Injection Guidelines</h3>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Patient Assessment</h4>
                                                <ul>
                                                    <li>Medical history review</li>
                                                    <li>Physical examination</li>
                                                    <li>Imaging studies (MRI, CT, X-ray)</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Pre-Procedure Instructions</h4>
                                                <ul>
                                                    <li>Medicationadjustments (e.g., blood thinners)</li>
                                                    <li>Fasting requirements</li>
                                                    <li>Arranging transportation</li>
                                                </ul>
                                            </div>

                                            <div class="col-lg-12 mb-4">
                                                <h3>Chapter 4: The Injection Procedure</h3>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Preparation:</h4>
                                                <ul>
                                                    <li>Sterile environment</li>
                                                    <li>Patient positioning</li>
                                                    <li>Local anesthesia application</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Injection Steps:</h4>
                                                <ul>
                                                    <li>Needleinsertion under fluoroscopic or ultrasound guidance</li>
                                                    <li>Medication administration</li>
                                                    <li>Post-injection monitoring</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Post-Procedure Care:</h4>
                                                <ul>
                                                    <li>Observation period</li>
                                                    <li>Activity restrictions</li>
                                                    <li>Pain management guidelines</li>
                                                </ul>
                                            </div>

                                            <div class="col-lg-12 mb-4">
                                                <h3>Chapter 5: Potential Risks andComplications</h3>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Common Risks:</h4>
                                                <ul>
                                                    <li>Infection</li>
                                                    <li>Bleeding</li>
                                                    <li>Allergic reactions</li>
                                                    <li>Nerve damage</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Managing Complications:</h4>
                                                <ul>
                                                    <li>Immediate intervention strategies</li>
                                                    <li>Follow-up care</li>
                                                    <li>Emergency protocols</li>
                                                </ul>
                                            </div>

                                            <div class="col-lg-12 mb-4">
                                                <h3>Chapter 6: Patient Education and Follow-Up</h3>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Patient Instructions:</h4>
                                                <ul>
                                                    <li>Post-injection care</li>
                                                    <li>Activity modifications</li>
                                                    <li>Signs of complications</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Follow-Up Appointments:</h4>
                                                <ul>
                                                    <li>Evaluation of injection efficacy</li>
                                                    <li>Further treatment planning</li>
                                                    <li>Long-term management strategies</li>
                                                </ul>
                                            </div>

                                            <div class="col-lg-12 mb-4">
                                                <h3>Chapter 7: Conclusion</h3>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Summary of Benefits:</h4>
                                                <ul>
                                                    <li>Effective pain relief</li>
                                                    <li>Improved quality of life</li>
                                                    <li>Enhanced diagnostic accuracy</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Future Directions</h4>
                                                <ul>
                                                    <li>Advances in injection techniques</li>
                                                    <li>Emerging therapies</li>
                                                    <li>Research and clinical trials</li>
                                                </ul>
                                            </div>
                                            <div class="col-lg-4">
                                                <h4>Appendices</h4>
                                                <ul>
                                                    <li>Glossaryof Terms</li>
                                                    <li>Frequently Asked Questions</li>
                                                    <li>Patient Resources and Support Groups</li>
                                                    <li>Patient Resources and Support Groups-References 
                                                    and Further Reading</li>
                                                </ul>
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                            </section>
                            <!-- Spine Injection Handbook : End -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    var activeTab = '<?php echo $activeTab?>';
</script>

<?php 
$account->addfooterjs('patient-education', array('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.11.4/jquery-ui.min.js', $assetUrl.'js/download.js'));
?>

<!-- Download Form -->
<div class="modal fade" id="download-pop" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-div px-3">
                    <form id="downloadFormModal" method="POST" action="">
                        <div class="row">
                            <h3>To download please fill out this field</h3>
                            <div class="col-lg-12">
                                <div class="mb-2">
                                    <label class="form-label">Your Name <span>*</span></label>
                                    <input type="text" class="form-control" placeholder="Full name here" name="name" data-type="string" data-label="Full Name">
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="mb-2">
                                    <label class="form-label">Country Code <span>*</span></label>
                                    <select name="cntry_code" class="form-control" data-type="string" data-label="Country Code">
                                        <option value="">Choose</option>
                                        <?php
                                        foreach($countryCode as $cntry){
                                            ?>
                                            <option value="<?php echo $cntry['shortcode']?>" <?php echo $cntry['shortcode'] == 'US'?'selected':''?>><?php echo $cntry['name']?> (<?php echo $cntry['code']?>)</option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-12">
                                <div class="mb-2">
                                    <label class="form-label">Phone <span>*</span></label>
                                    <input type="text" class="form-control" placeholder="Add Phone Number" name="phone" data-type="string" data-label="Phone">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-2">
                                    <label class="form-label">Email <span>*</span></label>
                                    <input type="text" class="form-control" placeholder="Add email" name="email" data-type="email" data-label="Email">
                                </div>
                            </div>
                            <div class="h-100 d-flex justify-content-center align-items-center">
                                <input type="hidden" name="type" id="form-type" value="">
                                <button type="submit" class="submit-btn-sml mt-4 submitBtn" type="submit">Submit</button>
                                <div class="download-loader" style="position:absolute;margin-top:25px;display:none;">
                                    <div class="spinner-border" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 text-center download-message"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Download Form -->