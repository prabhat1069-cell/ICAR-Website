<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IcarCentre;

class IcarCentreSeeder extends Seeder
{
    public function run(): void
    {
        $sites = [
            [
                'state' => 'Andhra Pradesh',
                'city' => 'Guntur',
                'pin_x' => 274.9,
                'pin_y' => 489.4,
                'centre_name' => 'ANGRAU, ARS, Lam',
                'url' => 'https://angrau.ac.in/ANGRU/Research_Stations.aspx',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Sateesh Babu', 'c' => [['c' => 'Urdbean', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Andhra Pradesh',
                'city' => 'Kadiri',
                'pin_x' => 226.5,
                'pin_y' => 540.2,
                'centre_name' => 'ANGRAU, ARS, Kadiri',
                'url' => 'https://angrau.ac.in/ANGRU/Research_Stations.aspx',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr Bommu Veera Bhaskara Reddy', 'c' => [['c' => 'Groundnut', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Arunachal Pradesh',
                'city' => 'Dirang',
                'pin_x' => 526.8,
                'pin_y' => 235.5,
                'centre_name' => 'ICAR-CITH RS, Dirang',
                'url' => 'https://cith.icar.gov.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr Supreetha BG', 'c' => [['c' => 'Persimmon', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Bihar',
                'city' => 'Pusa',
                'pin_x' => 386.7,
                'pin_y' => 267.2,
                'centre_name' => 'ICAR-IARI RS, Pusa',
                'url' => 'https://www.iari.res.in/en/index.php',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Satheesh Naik SJ', 'c' => [['c' => 'Pigeonpea', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Delhi',
                'city' => 'New Delhi',
                'pin_x' => 205.2,
                'pin_y' => 206.0,
                'centre_name' => 'ICAR-IARI & ICAR-NBPGR, New Delhi',
                'url' => 'https://www.iari.res.in/en/index.php',
                'has_lead' => true,
                'pis_data' => [
                    ['n' => 'Dr. Firoz Hossain', 'c' => [['c' => 'Maize', 'l' => true], ['c' => 'Field DH Facility', 'l' => true], ['c' => 'Lab DH Facility', 'l' => true], ['c' => 'Coordinating Cell', 'l' => true]]],
                    ['n' => 'Dr. Gograj Singh Jat', 'c' => [['c' => 'Bitter gourd', 'l' => true]]],
                    ['n' => 'Dr. Sandeep Kumar Lal', 'c' => [['c' => 'Seed-based Input Delivery', 'l' => true], ['c' => 'ISTA-accredited Lab', 'l' => false]]],
                    ['n' => 'Dr. Gyanendra Singh', 'c' => [['c' => 'Seed Systems Facilitation', 'l' => true]]],
                    ['n' => 'Dr. Naveen Singh', 'c' => [['c' => 'Mustard', 'l' => false]]],
                    ['n' => 'Dr. S.K Lal', 'c' => [['c' => 'Soybean', 'l' => false]]],
                    ['n' => 'Prof C. Bharadwaj', 'c' => [['c' => 'Chickpea', 'l' => false]]],
                    ['n' => 'Dr. R. S. Raje', 'c' => [['c' => 'Pigeonpea', 'l' => false]]],
                    ['n' => 'Dr. H.K Dikshit', 'c' => [['c' => 'Lentil', 'l' => false]]],
                    ['n' => 'Dr. H.K. Dikshit', 'c' => [['c' => 'Mungbean', 'l' => false]]],
                    ['n' => 'Dr. RK Yadav', 'c' => [['c' => 'Okra', 'l' => false]]],
                    ['n' => 'Dr. J K Ranjan', 'c' => [['c' => 'Bottle gourd', 'l' => false]]],
                    ['n' => 'Dr Jai Prakash', 'c' => [['c' => 'Papaya', 'l' => false]]],
                    ['n' => 'Dr Rakesh Singh', 'c' => [['c' => 'National DNA Fingerprinting Facility', 'l' => true]]],
                    ['n' => 'Dr. V. Celia Chalam', 'c' => [['c' => 'Plant Quarantine Facility', 'l' => true]]]
                ],
            ],
            [
                'state' => 'Gujarat',
                'city' => 'Amreli',
                'pin_x' => 78.5,
                'pin_y' => 368.0,
                'centre_name' => 'JAU, ARS, Amreli',
                'url' => 'https://jau.in/agricultural-research-station-amreli',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Gohil Vanrajbhai Nathabhai', 'c' => [['c' => 'Sesame', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Gujarat',
                'city' => 'Anand',
                'pin_x' => 115.8,
                'pin_y' => 346.6,
                'centre_name' => 'AAU, Anand',
                'url' => 'https://www.aau.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. R. R. Acharya', 'c' => [['c' => 'Okra', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Gujarat',
                'city' => 'Junagadh',
                'pin_x' => 62.3,
                'pin_y' => 369.6,
                'centre_name' => 'ICAR-IIGR, Junagadh',
                'url' => 'https://icar-iigr.org.in/',
                'has_lead' => true,
                'pis_data' => [
                    ['n' => 'Dr. Rukam Singh Tomar', 'c' => [['c' => 'Groundnut', 'l' => true], ['c' => 'Lab DH Facility', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Haryana',
                'city' => 'Hisar',
                'pin_x' => 174.5,
                'pin_y' => 194.3,
                'centre_name' => 'CCSHAU, Hisar',
                'url' => 'https://hau.ac.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Ram Avtar', 'c' => [['c' => 'Mustard', 'l' => false]]],
                    ['n' => 'Dr. Pawan Kumar', 'c' => [['c' => 'Mungbean', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Haryana',
                'city' => 'Karnal',
                'pin_x' => 201.6,
                'pin_y' => 181.9,
                'centre_name' => 'ICAR-IARI RS, Karnal',
                'url' => 'https://www.iari.res.in/en/index.php',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Sangita Yadav', 'c' => [['c' => 'Seed-based Input Delivery', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Jammu and Kashmir',
                'city' => 'Srinagar',
                'pin_x' => 154.7,
                'pin_y' => 82.3,
                'centre_name' => 'ICAR-CITH, Srinagar',
                'url' => 'https://cith.icar.gov.in/',
                'has_lead' => true,
                'pis_data' => [
                    ['n' => 'Dr M. K. Verma', 'c' => [['c' => 'Persimmon', 'l' => true]]]
                ],
            ],
            [
                'state' => 'Jharkhand',
                'city' => 'Koderma',
                'pin_x' => 385.0,
                'pin_y' => 302.0,
                'centre_name' => 'ICAR-IARI Jharkhand',
                'url' => 'https://www.iarij.res.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Santosh Kumar', 'c' => [['c' => 'Maize', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Jharkhand',
                'city' => 'Ranchi',
                'pin_x' => 380.3,
                'pin_y' => 328.6,
                'centre_name' => 'ICAR-IIAB, Ranchi',
                'url' => 'https://iiab.icar.gov.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Omkar Maharudra Limbalkar', 'c' => [['c' => 'Mustard', 'l' => false]]],
                    ['n' => 'Dr. Sudhir Kumar', 'c' => [['c' => 'Chickpea', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Karnataka',
                'city' => 'Bengaluru',
                'pin_x' => 213.5,
                'pin_y' => 563.5,
                'centre_name' => 'ICAR-IIHR, UAS-GKVK & ICAR-NISST, Bengaluru',
                'url' => 'https://iihr.res.in/',
                'has_lead' => true,
                'pis_data' => [
                    ['n' => 'Dr. C. Vasugi', 'c' => [['c' => 'Papaya', 'l' => true]]],
                    ['n' => 'Dr. Sripathy K.V.', 'c' => [['c' => 'ISTA-accredited Lab', 'l' => true]]],
                    ['n' => 'Dr. S.D. Nehru', 'c' => [['c' => 'Sunflower', 'l' => false]]],
                    ['n' => 'Dr. Manjunatha Gowda D C', 'c' => [['c' => 'Okra', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Karnataka',
                'city' => 'Dharwad',
                'pin_x' => 159.3,
                'pin_y' => 509.2,
                'centre_name' => 'UAS, Dharwad',
                'url' => 'https://uasd.edu/',
                'has_lead' => true,
                'pis_data' => [
                    ['n' => 'Dr. G. Somanagouda', 'c' => [['c' => 'Soybean', 'l' => true]]],
                    ['n' => 'Dr. Shamarao Jahagirdar', 'c' => [['c' => 'Soybean', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Madhya Pradesh',
                'city' => 'Indore',
                'pin_x' => 183.6,
                'pin_y' => 342.3,
                'centre_name' => 'ICAR-IISR, Indore',
                'url' => 'https://iisrindore.icar.gov.in/',
                'has_lead' => true,
                'pis_data' => [
                    ['n' => 'Dr. Vangala Rajesh', 'c' => [['c' => 'Soybean', 'l' => true], ['c' => 'Lab DH Facility', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Madhya Pradesh',
                'city' => 'Jabalpur',
                'pin_x' => 258.9,
                'pin_y' => 332.9,
                'centre_name' => 'JNKVV, Jabalpur',
                'url' => 'http://jnkvv.org/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Anita Babbar', 'c' => [['c' => 'Chickpea', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Madhya Pradesh',
                'city' => 'Sehore',
                'pin_x' => 212.1,
                'pin_y' => 335.8,
                'centre_name' => 'RVSKVV, Sehore',
                'url' => 'http://www.rvskvv.net/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. M. D. Vyas', 'c' => [['c' => 'Soybean', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Maharashtra',
                'city' => 'Akola',
                'pin_x' => 205.6,
                'pin_y' => 390.8,
                'centre_name' => 'PDKV, Akola',
                'url' => 'https://www.pdkv.ac.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. S. S. Nichal', 'c' => [['c' => 'Soybean', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Maharashtra',
                'city' => 'Rahuri',
                'pin_x' => 163.6,
                'pin_y' => 431.1,
                'centre_name' => 'MPKV, Rahuri',
                'url' => 'https://mpkv.ac.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. V. R. Awari', 'c' => [['c' => 'Sweet Sorghum', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Punjab',
                'city' => 'Ludhiana',
                'pin_x' => 176.4,
                'pin_y' => 154.1,
                'centre_name' => 'ICAR-IIMR & PAU, Ludhiana',
                'url' => 'https://iimr.icar.gov.in/',
                'has_lead' => true,
                'pis_data' => [
                    ['n' => 'Dr. Bhupender Kumar', 'c' => [['c' => 'Maize', 'l' => true], ['c' => 'Seed Systems Facilitation', 'l' => false], ['c' => 'Field DH Facility', 'l' => false]]],
                    ['n' => 'Dr. Gurpreet Kaur', 'c' => [['c' => 'Mustard', 'l' => false]]],
                    ['n' => 'Dr. Inderjit Singh', 'c' => [['c' => 'Pigeonpea', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Rajasthan',
                'city' => 'Bharatpur',
                'pin_x' => 211.4,
                'pin_y' => 239.2,
                'centre_name' => 'ICAR-IIRMR, Bharatpur',
                'url' => 'https://www.iirmr.res.in/',
                'has_lead' => true,
                'pis_data' => [
                    ['n' => 'Dr. Vijay Veer Singh', 'c' => [['c' => 'Mustard', 'l' => true]]]
                ],
            ],
            [
                'state' => 'Rajasthan',
                'city' => 'Bikaner',
                'pin_x' => 123.1,
                'pin_y' => 220.3,
                'centre_name' => 'ICAR-IIGR RRS, Bikaner',
                'url' => 'https://icar-iigr.org.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Narendra Kumar', 'c' => [['c' => 'Groundnut', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Rajasthan',
                'city' => 'Jobner / Jaipur',
                'pin_x' => 171.6,
                'pin_y' => 245.8,
                'centre_name' => 'SKNAU, Jobner & RARI, Durgapura',
                'url' => 'https://www.sknau.ac.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Manohar Ram', 'c' => [['c' => 'Mustard', 'l' => false]]],
                    ['n' => 'Dr. S. K. Jain', 'c' => [['c' => 'Chickpea', 'l' => false]]],
                    ['n' => 'Dr. S S Punia', 'c' => [['c' => 'Mungbean', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Rajasthan',
                'city' => 'Jodhpur',
                'pin_x' => 116.9,
                'pin_y' => 258.7,
                'centre_name' => 'AU, ARS Mandor, Jodhpur',
                'url' => 'https://www.aujodhpur.ac.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Dan Singh Jakhar', 'c' => [['c' => 'Sesame', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Rajasthan',
                'city' => 'Kota',
                'pin_x' => 176.8,
                'pin_y' => 285.6,
                'centre_name' => 'AU, ARS, Kota',
                'url' => 'https://aukota.org/ARSK',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Khajan Singh', 'c' => [['c' => 'Urdbean', 'l' => false]]],
                    ['n' => 'Dr. Bhuri Singh', 'c' => [['c' => 'Seed Systems Facilitation', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Tamil Nadu',
                'city' => 'Coimbatore',
                'pin_x' => 200.3,
                'pin_y' => 611.5,
                'centre_name' => 'TNAU, Coimbatore',
                'url' => 'https://tnau.ac.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. A. Mahalingam', 'c' => [['c' => 'Sunflower', 'l' => false]]],
                    ['n' => 'Dr. D. Kavithamani', 'c' => [['c' => 'Sweet Sorghum', 'l' => false]]],
                    ['n' => 'Dr. J. Auxcilia', 'c' => [['c' => 'Papaya', 'l' => false]]],
                    ['n' => 'Dr. R. Umarani', 'c' => [['c' => 'Seed-based Input Delivery', 'l' => false], ['c' => 'Seed Systems Facilitation', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Tamil Nadu',
                'city' => 'Vamban',
                'pin_x' => 240.2,
                'pin_y' => 625.6,
                'centre_name' => 'TNAU, NPRC, Vamban',
                'url' => 'https://tnau.ac.in/site/prs-vamban/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. K. Thiyagu', 'c' => [['c' => 'Urdbean', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Tamil Nadu',
                'city' => 'Vridhachalam',
                'pin_x' => 251.5,
                'pin_y' => 599.8,
                'centre_name' => 'TNAU, RRS, Vridhachalam',
                'url' => 'https://tnau.ac.in/site/research-vridhachalam/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. A. Mothilal', 'c' => [['c' => 'Groundnut', 'l' => false]]],
                    ['n' => 'Dr. K. Bharathi Kumar', 'c' => [['c' => 'Sesame', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Telangana',
                'city' => 'Hyderabad',
                'pin_x' => 231.6,
                'pin_y' => 466.4,
                'centre_name' => 'ICAR-IIOR, PJTSAU, ICAR-IIMR & ICAR-NBPGR, Hyderabad',
                'url' => 'https://www.icar-iior.org.in/',
                'has_lead' => true,
                'pis_data' => [
                    ['n' => 'Dr. Hari Prakash Meena', 'c' => [['c' => 'Sunflower', 'l' => true]]],
                    ['n' => 'Dr. Ramya K.T', 'c' => [['c' => 'Sesame', 'l' => true]]],
                    ['n' => 'Dr. A V Umakanth', 'c' => [['c' => 'Sweet Sorghum', 'l' => true]]],
                    ['n' => 'Dr. D. Bhadru', 'c' => [['c' => 'Maize', 'l' => false]]],
                    ['n' => 'Dr. L. Saravanan', 'c' => [['c' => 'Plant Quarantine Facility', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Uttar Pradesh',
                'city' => 'Kanpur',
                'pin_x' => 272.8,
                'pin_y' => 256.6,
                'centre_name' => 'ICAR-IIPR, Kanpur',
                'url' => 'https://www.icar-iipr.org.in/',
                'has_lead' => true,
                'pis_data' => [
                    ['n' => 'Dr. Avinash Kumar Srivastava', 'c' => [['c' => 'Chickpea', 'l' => true]]],
                    ['n' => 'Dr. Abhishek Bohra', 'c' => [['c' => 'Pigeonpea', 'l' => true]]],
                    ['n' => 'Dr. Jitendra Kumar', 'c' => [['c' => 'Lentil', 'l' => true]]],
                    ['n' => 'Dr. Debjyoti Sen Gupta', 'c' => [['c' => 'Urdbean', 'l' => true]]],
                    ['n' => 'Dr. Biswajit Mondal', 'c' => [['c' => 'Mungbean', 'l' => true]]],
                    ['n' => 'Dr. P.K. Katiyar', 'c' => [['c' => 'Pulse quality lab', 'l' => true]]]
                ],
            ],
            [
                'state' => 'Uttar Pradesh',
                'city' => 'Varanasi',
                'pin_x' => 329.5,
                'pin_y' => 284.0,
                'centre_name' => 'ICAR-IIVR, Varanasi',
                'url' => 'https://iivr.icar.gov.in/',
                'has_lead' => true,
                'pis_data' => [
                    ['n' => 'Dr. Pradip Karmakar', 'c' => [['c' => 'Okra', 'l' => true]]],
                    ['n' => 'Dr. Keshav Kant Gautam', 'c' => [['c' => 'Bottle gourd', 'l' => true], ['c' => 'Bitter gourd', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Uttarakhand',
                'city' => 'Pantnagar / Almora / Mukteshwar',
                'pin_x' => 257.2,
                'pin_y' => 189.4,
                'centre_name' => 'GBPUAT Pantnagar, ICAR-VPKAS Almora & ICAR-CITH Mukteshwar',
                'url' => 'https://vpkas.icar.gov.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Rajesh Kumar Khulbe', 'c' => [['c' => 'Maize', 'l' => false]]],
                    ['n' => 'Dr. S.K. Verma', 'c' => [['c' => 'Urdbean', 'l' => false]]],
                    ['n' => 'Dr Arun Kishore', 'c' => [['c' => 'Persimmon', 'l' => false]]]
                ],
            ],
            [
                'state' => 'West Bengal',
                'city' => 'Mohanpur',
                'pin_x' => 447.7,
                'pin_y' => 335.8,
                'centre_name' => 'BCKV, Mohanpur',
                'url' => 'https://www.bckv.edu.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. Arpita Das', 'c' => [['c' => 'Lentil', 'l' => false]]]
                ],
            ],
            [
                'state' => 'Kerala',
                'city' => 'Thiruvananthapuram / Thrissur',
                'pin_x' => 192.0,
                'pin_y' => 635.0,
                'centre_name' => 'ICAR-CTCRI & KAU, Kerala',
                'url' => 'https://ctcri.icar.gov.in/',
                'has_lead' => false,
                'pis_data' => [
                    ['n' => 'Dr. C. Mohan', 'c' => [['c' => 'Papaya', 'l' => false], ['c' => 'Tropical Horticulture', 'l' => false]]]
                ],
            ],
        ];

        foreach ($sites as $site) {
            IcarCentre::create($site);
        }
    }
}

