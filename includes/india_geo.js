/**
 * includes/india_geo.js - Dynamic India States, Cities, PIN Code & Phone Helpers
 */
(function(window) {
  'use strict';

  const INDIA_GEO_DATA = {
  "Andaman and Nicobar Islands": {
    "prefixes": [
      "744"
    ],
    "cities": [
      "Nicobar",
      "North and Middle Andaman",
      "South Andaman",
      "Port Blair"
    ]
  },
  "Andhra Pradesh": {
    "prefixes": [
      "51",
      "52",
      "53"
    ],
    "cities": [
      "Alluri Sitharama Raju",
      "Anakapalli",
      "Ananthapuramu",
      "Annamayya",
      "Bapatla",
      "Chittoor",
      "Dr. B.R. Ambedkar Konaseema",
      "East Godavari",
      "Eluru",
      "Guntur",
      "Kakinada",
      "Krishna",
      "Kurnool",
      "Nandyal",
      "NTR",
      "Palnadu",
      "Parvathipuram Manyam",
      "Prakasam",
      "Srikakulam",
      "Sri Potti Sriramulu Nellore",
      "Sri Sathya Sai",
      "Tirupati",
      "Vijayawada",
      "Visakhapatnam",
      "Vizianagaram",
      "West Godavari",
      "YSR Kadapa"
    ]
  },
  "Arunachal Pradesh": {
    "prefixes": [
      "790",
      "791",
      "792"
    ],
    "cities": [
      "Anjaw",
      "Changlang",
      "Dibang Valley",
      "East Kameng",
      "East Siang",
      "Itanagar",
      "Kamle",
      "Kra Daadi",
      "Kurung Kumey",
      "Lepa Rada",
      "Lohit",
      "Longding",
      "Lower Dibang Valley",
      "Lower Siang",
      "Lower Subansiri",
      "Namsai",
      "Pakke Kessang",
      "Papum Pare",
      "Shi Yomi",
      "Siang",
      "Tawang",
      "Tirap",
      "Upper Siang",
      "Upper Subansiri",
      "West Kameng",
      "West Siang"
    ]
  },
  "Assam": {
    "prefixes": [
      "78"
    ],
    "cities": [
      "Baksa",
      "Barpeta",
      "Biswanath",
      "Bongaigaon",
      "Cachar",
      "Charaideo",
      "Chirang",
      "Darrang",
      "Dhemaji",
      "Dhubri",
      "Dibrugarh",
      "Dima Hasao",
      "Goalpara",
      "Golaghat",
      "Guwahati",
      "Hailakandi",
      "Hojai",
      "Jorhat",
      "Kamrup",
      "Kamrup Metropolitan",
      "Karbi Anglong",
      "Karimganj",
      "Kokrajhar",
      "Lakhimpur",
      "Majuli",
      "Morigaon",
      "Nagaon",
      "Nalbari",
      "Sivasagar",
      "Sonitpur",
      "South Salmara-Mankachar",
      "Tinsukia",
      "Udalguri",
      "West Karbi Anglong"
    ]
  },
  "Bihar": {
    "prefixes": [
      "80",
      "81",
      "82",
      "84",
      "85"
    ],
    "cities": [
      "Araria",
      "Arwal",
      "Aurangabad",
      "Banka",
      "Begusarai",
      "Bhagalpur",
      "Bhojpur",
      "Buxar",
      "Darbhanga",
      "East Champaran",
      "Gaya",
      "Gopalganj",
      "Jamui",
      "Jehanabad",
      "Kaimur",
      "Katihar",
      "Khagaria",
      "Kishanganj",
      "Lakhisarai",
      "Madhepura",
      "Madhubani",
      "Munger",
      "Muzaffarpur",
      "Nalanda",
      "Nawada",
      "Patna",
      "Purnia",
      "Rohtas",
      "Saharsa",
      "Samastipur",
      "Saran",
      "Sheikhpura",
      "Sheohar",
      "Sitamarhi",
      "Siwan",
      "Supaul",
      "Vaishali",
      "West Champaran"
    ]
  },
  "Chandigarh": {
    "prefixes": [
      "16"
    ],
    "cities": [
      "Chandigarh"
    ]
  },
  "Chhattisgarh": {
    "prefixes": [
      "49"
    ],
    "cities": [
      "Balod",
      "Baloda Bazar",
      "Balrampur",
      "Bastar",
      "Bemetara",
      "Bijapur",
      "Bilaspur",
      "Dantewada",
      "Dhamtari",
      "Durg",
      "Gariaband",
      "Gaurela-Pendra-Marwahi",
      "Janjgir-Champa",
      "Jashpur",
      "Kabirdham",
      "Kanker",
      "Khairagarh",
      "Kondagaon",
      "Korba",
      "Koriya",
      "Mahasamund",
      "Manendragarh",
      "Mohla-Manpur",
      "Mungeli",
      "Narayanpur",
      "Raigarh",
      "Raipur",
      "Rajnandgaon",
      "Sakti",
      "Sarangarh-Bilaigarh",
      "Sukma",
      "Surajpur",
      "Surguja"
    ]
  },
  "Dadra and Nagar Haveli and Daman and Diu": {
    "prefixes": [
      "396"
    ],
    "cities": [
      "Dadra and Nagar Haveli",
      "Daman",
      "Diu",
      "Silvassa"
    ]
  },
  "Delhi": {
    "prefixes": [
      "11"
    ],
    "cities": [
      "Central Delhi",
      "East Delhi",
      "New Delhi",
      "North Delhi",
      "North East Delhi",
      "North West Delhi",
      "Shahdara",
      "South Delhi",
      "South East Delhi",
      "South West Delhi",
      "West Delhi"
    ]
  },
  "Goa": {
    "prefixes": [
      "403"
    ],
    "cities": [
      "North Goa",
      "South Goa",
      "Panaji",
      "Margao",
      "Vasco da Gama",
      "Mapusa",
      "Ponda"
    ]
  },
  "Gujarat": {
    "prefixes": [
      "36",
      "37",
      "38",
      "39"
    ],
    "cities": [
      "Ahmedabad",
      "Amreli",
      "Anand",
      "Aravalli",
      "Banaskantha",
      "Bharuch",
      "Bhavnagar",
      "Botad",
      "Chhota Udaipur",
      "Dahod",
      "Dang",
      "Devbhumi Dwarka",
      "Gandhinagar",
      "Gir Somnath",
      "Jamnagar",
      "Junagadh",
      "Kheda",
      "Kutch",
      "Mahisagar",
      "Mehsana",
      "Morbi",
      "Narmada",
      "Navsari",
      "Panchmahal",
      "Patan",
      "Porbandar",
      "Rajkot",
      "Sabarkantha",
      "Surat",
      "Surendranagar",
      "Tapi",
      "Vadodara",
      "Valsad"
    ]
  },
  "Haryana": {
    "prefixes": [
      "12",
      "13"
    ],
    "cities": [
      "Ambala",
      "Bhiwani",
      "Charkhi Dadri",
      "Faridabad",
      "Fatehabad",
      "Gurugram",
      "Hisar",
      "Jhajjar",
      "Jind",
      "Kaithal",
      "Karnal",
      "Kurukshetra",
      "Mahendragarh",
      "Nuh",
      "Palwal",
      "Panchkula",
      "Panipat",
      "Rewari",
      "Rohtak",
      "Sirsa",
      "Sonipat",
      "Yamunanagar"
    ]
  },
  "Himachal Pradesh": {
    "prefixes": [
      "17"
    ],
    "cities": [
      "Bilaspur",
      "Chamba",
      "Hamirpur",
      "Kangra",
      "Kinnaur",
      "Kullu",
      "Lahaul and Spiti",
      "Mandi",
      "Shimla",
      "Sirmaur",
      "Solan",
      "Una",
      "Dharamshala"
    ]
  },
  "Jammu and Kashmir": {
    "prefixes": [
      "18",
      "190",
      "191",
      "192",
      "193"
    ],
    "cities": [
      "Anantnag",
      "Bandipora",
      "Baramulla",
      "Budgam",
      "Doda",
      "Ganderbal",
      "Jammu",
      "Kathua",
      "Kishtwar",
      "Kulgam",
      "Kupwara",
      "Poonch",
      "Pulwama",
      "Rajouri",
      "Ramban",
      "Reasi",
      "Samba",
      "Shopian",
      "Srinagar",
      "Udhampur"
    ]
  },
  "Jharkhand": {
    "prefixes": [
      "81",
      "82",
      "83"
    ],
    "cities": [
      "Bokaro",
      "Chatra",
      "Deoghar",
      "Dhanbad",
      "Dumka",
      "East Singhbhum (Jamshedpur)",
      "Garhwa",
      "Giridih",
      "Godda",
      "Gumla",
      "Hazaribagh",
      "Jamtara",
      "Khunti",
      "Koderma",
      "Latehar",
      "Lohardaga",
      "Pakur",
      "Palamu",
      "Ramgarh",
      "Ranchi",
      "Sahibganj",
      "Seraikela Kharsawan",
      "Simdega",
      "West Singhbhum"
    ]
  },
  "Karnataka": {
    "prefixes": [
      "56",
      "57",
      "58",
      "59"
    ],
    "cities": [
      "Bagalkot",
      "Ballari",
      "Belagavi",
      "Bengaluru Rural",
      "Bengaluru Urban",
      "Bidar",
      "Chamarajanagar",
      "Chikkaballapura",
      "Chikkamagaluru",
      "Chitradurga",
      "Dakshina Kannada (Mangaluru)",
      "Davanagere",
      "Dharwad (Hubballi)",
      "Gadag",
      "Hassan",
      "Haveri",
      "Kalaburagi",
      "Kodagu",
      "Kolar",
      "Koppal",
      "Mandya",
      "Mysuru",
      "Raichur",
      "Ramanagara",
      "Shivamogga",
      "Tumakuru",
      "Udupi",
      "Uttara Kannada",
      "Vijayanagara",
      "Vijayapura",
      "Yadgir"
    ]
  },
  "Kerala": {
    "prefixes": [
      "67",
      "68",
      "69"
    ],
    "cities": [
      "Alappuzha",
      "Ernakulam (Kochi)",
      "Idukki",
      "Kannur",
      "Kasaragod",
      "Kollam",
      "Kottayam",
      "Kozhikode",
      "Malappuram",
      "Palakkad",
      "Pathanamthitta",
      "Thiruvananthapuram",
      "Thrissur",
      "Wayanad"
    ]
  },
  "Ladakh": {
    "prefixes": [
      "194"
    ],
    "cities": [
      "Kargil",
      "Leh"
    ]
  },
  "Lakshadweep": {
    "prefixes": [
      "682"
    ],
    "cities": [
      "Kavaratti",
      "Agatti",
      "Amini",
      "Andrott",
      "Minicoy"
    ]
  },
  "Madhya Pradesh": {
    "prefixes": [
      "45",
      "46",
      "47",
      "48"
    ],
    "cities": [
      "Agar Malwa",
      "Alirajpur",
      "Anuppur",
      "Ashoknagar",
      "Balaghat",
      "Barwani",
      "Betul",
      "Bhind",
      "Bhopal",
      "Burhanpur",
      "Chhatarpur",
      "Chhindwara",
      "Damoh",
      "Datia",
      "Dewas",
      "Dhar",
      "Dindori",
      "Guna",
      "Gwalior",
      "Harda",
      "Hoshangabad (Narmadapuram)",
      "Indore",
      "Jabalpur",
      "Jhabua",
      "Katni",
      "Khandwa",
      "Khargone",
      "Maihar",
      "Mandla",
      "Mandsaur",
      "Morena",
      "Narsinghpur",
      "Neemuch",
      "Niwari",
      "Panna",
      "Raisen",
      "Rajgarh",
      "Ratlam",
      "Rewa",
      "Sagar",
      "Satna",
      "Sehore",
      "Seoni",
      "Shahdol",
      "Shajapur",
      "Sheopur",
      "Shivpuri",
      "Sidhi",
      "Singrauli",
      "Tikamgarh",
      "Ujjain",
      "Umaria",
      "Vidisha"
    ]
  },
  "Maharashtra": {
    "prefixes": [
      "40",
      "41",
      "42",
      "43",
      "44"
    ],
    "cities": [
      "Ahmednagar",
      "Akola",
      "Amravati",
      "Beed",
      "Bhandara",
      "Buldhana",
      "Chandrapur",
      "Chhatrapati Sambhaji Nagar (Aurangabad)",
      "Dharashiv (Osmanabad)",
      "Dhule",
      "Gadchiroli",
      "Gondia",
      "Hingoli",
      "Jalgaon",
      "Jalna",
      "Kolhapur",
      "Latur",
      "Mumbai City",
      "Mumbai Suburban",
      "Nagpur",
      "Nanded",
      "Nandurbar",
      "Nashik",
      "Navi Mumbai",
      "Palghar",
      "Parbhani",
      "Pune",
      "Raigad",
      "Ratnagiri",
      "Sangli",
      "Satara",
      "Sindhudurg",
      "Solapur",
      "Thane",
      "Wardha",
      "Washim",
      "Yavatmal"
    ]
  },
  "Manipur": {
    "prefixes": [
      "795"
    ],
    "cities": [
      "Bishnupur",
      "Chandel",
      "Churachandpur",
      "Imphal East",
      "Imphal West",
      "Jiribam",
      "Kakching",
      "Kamjong",
      "Kangpokpi",
      "Noney",
      "Pherzawl",
      "Senapati",
      "Tamenglong",
      "Tengnoupal",
      "Thoubal",
      "Ukhrul"
    ]
  },
  "Meghalaya": {
    "prefixes": [
      "793",
      "794"
    ],
    "cities": [
      "East Garo Hills",
      "East Jaintia Hills",
      "East Khasi Hills (Shillong)",
      "Eastern West Khasi Hills",
      "North Garo Hills",
      "Ri Bhoi",
      "South Garo Hills",
      "South West Garo Hills",
      "South West Khasi Hills",
      "West Garo Hills",
      "West Jaintia Hills",
      "West Khasi Hills"
    ]
  },
  "Mizoram": {
    "prefixes": [
      "796"
    ],
    "cities": [
      "Aizawl",
      "Champhai",
      "Hnahthial",
      "Khawzawl",
      "Kolasib",
      "Lawngtlai",
      "Lunglei",
      "Mamit",
      "Saiha",
      "Saitual",
      "Serchhip"
    ]
  },
  "Nagaland": {
    "prefixes": [
      "797",
      "798"
    ],
    "cities": [
      "Chumoukedima",
      "Dimapur",
      "Kiphire",
      "Kohima",
      "Longleng",
      "Mokokchung",
      "Mon",
      "Niuland",
      "Noklak",
      "Peren",
      "Phek",
      "Shamator",
      "Tseminyu",
      "Tuensang",
      "Wokha",
      "Zunheboto"
    ]
  },
  "Odisha": {
    "prefixes": [
      "75",
      "76",
      "77"
    ],
    "cities": [
      "Angul",
      "Balangir",
      "Balasore",
      "Bargarh",
      "Bhadrak",
      "Boudh",
      "Cuttack",
      "Deogarh",
      "Dhenkanal",
      "Gajapati",
      "Ganjam",
      "Jagatsinghpur",
      "Jajpur",
      "Jharsuguda",
      "Kalahandi",
      "Kandhamal",
      "Kendrapara",
      "Kendujhar",
      "Khordha (Bhubaneswar)",
      "Koraput",
      "Malkangiri",
      "Mayurbhanj",
      "Nabarangpur",
      "Nayagarh",
      "Nuapada",
      "Puri",
      "Rayagada",
      "Sambalpur",
      "Subarnapur",
      "Sundergarh"
    ]
  },
  "Puducherry": {
    "prefixes": [
      "605",
      "607",
      "609",
      "673",
      "533"
    ],
    "cities": [
      "Karaikal",
      "Mahe",
      "Puducherry",
      "Yanam"
    ]
  },
  "Punjab": {
    "prefixes": [
      "14",
      "15"
    ],
    "cities": [
      "Amritsar",
      "Barnala",
      "Bathinda",
      "Faridkot",
      "Fatehgarh Sahib",
      "Fazilka",
      "Ferozepur",
      "Gurdaspur",
      "Hoshiarpur",
      "Jalandhar",
      "Kapurthala",
      "Ludhiana",
      "Malerkotla",
      "Mansa",
      "Moga",
      "Muktsar",
      "Pathankot",
      "Patiala",
      "Rupnagar",
      "Sahibzada Ajit Singh Nagar (Mohali)",
      "Sangrur",
      "Shahid Bhagat Singh Nagar",
      "Tarn Taran"
    ]
  },
  "Rajasthan": {
    "prefixes": [
      "30",
      "31",
      "32",
      "33",
      "34"
    ],
    "cities": [
      "Ajmer",
      "Alwar",
      "Anupgarh",
      "Balotra",
      "Banswara",
      "Baran",
      "Barmer",
      "Beawar",
      "Bharatpur",
      "Bhilwara",
      "Bikaner",
      "Bundi",
      "Chittorgarh",
      "Churu",
      "Dausa",
      "Deeg",
      "Dholpur",
      "Didwana-Kuchaman",
      "Dudu",
      "Dungarpur",
      "Ganganagar",
      "Gangapur City",
      "Hanumangarh",
      "Jaipur",
      "Jaipur Rural",
      "Jaisalmer",
      "Jalore",
      "Jhalawar",
      "Jhunjhunu",
      "Jodhpur",
      "Jodhpur Rural",
      "Karauli",
      "Kekri",
      "Khairthal-Tijara",
      "Kota",
      "Kotputli-Behror",
      "Nagaur",
      "Neem Ka Thana",
      "Pali",
      "Phalodi",
      "Pratapgarh",
      "Rajsamand",
      "Salumbar",
      "Sanchore",
      "Sawai Madhopur",
      "Shahpura",
      "Sikar",
      "Sirohi",
      "Tonk",
      "Udaipur"
    ]
  },
  "Sikkim": {
    "prefixes": [
      "737"
    ],
    "cities": [
      "Gangtok",
      "Gyalshing",
      "Mangan",
      "Namchi",
      "Pakyong",
      "Soreng"
    ]
  },
  "Tamil Nadu": {
    "prefixes": [
      "60",
      "61",
      "62",
      "63",
      "64"
    ],
    "cities": [
      "Ariyalur",
      "Chengalpattu",
      "Chennai",
      "Coimbatore",
      "Cuddalore",
      "Dharmapuri",
      "Dindigul",
      "Erode",
      "Kallakurichi",
      "Kanchipuram",
      "Kanyakumari",
      "Karur",
      "Krishnagiri",
      "Madurai",
      "Mayiladuthurai",
      "Nagapattinam",
      "Namakkal",
      "Nilgiris",
      "Perambalur",
      "Pudukkottai",
      "Ramanathapuram",
      "Ranipet",
      "Salem",
      "Sivaganga",
      "Tenkasi",
      "Thanjavur",
      "Theni",
      "Thoothukudi",
      "Tiruchirappalli",
      "Tirunelveli",
      "Tirupathur",
      "Tiruppur",
      "Tiruvallur",
      "Tiruvannamalai",
      "Tiruvarur",
      "Vellore",
      "Viluppuram",
      "Virudhunagar"
    ]
  },
  "Telangana": {
    "prefixes": [
      "50"
    ],
    "cities": [
      "Adilabad",
      "Bhadradri Kothagudem",
      "Hanamkonda",
      "Hyderabad",
      "Jagtial",
      "Jangaon",
      "Jayashankar Bhupalpally",
      "Jogulamba Gadwal",
      "Kamareddy",
      "Karimnagar",
      "Khammam",
      "Kumuram Bheem Asifabad",
      "Mahabubabad",
      "Mahabubnagar",
      "Mancherial",
      "Medak",
      "Medchal-Malkajgiri",
      "Mulugu",
      "Nagarkurnool",
      "Nalgonda",
      "Narayanpet",
      "Nirmal",
      "Nizamabad",
      "Peddapalli",
      "Rajanna Sircilla",
      "Ranga Reddy",
      "Sangareddy",
      "Siddipet",
      "Suryapet",
      "Vikarabad",
      "Wanaparthy",
      "Warangal",
      "Yadadri Bhuvanagiri"
    ]
  },
  "Tripura": {
    "prefixes": [
      "799"
    ],
    "cities": [
      "Agartala",
      "Dhalai",
      "Gomati",
      "Khowai",
      "North Tripura",
      "Sepahijala",
      "South Tripura",
      "Unakoti",
      "West Tripura"
    ]
  },
  "Uttar Pradesh": {
    "prefixes": [
      "20",
      "21",
      "22",
      "23",
      "24",
      "25",
      "26",
      "27",
      "28"
    ],
    "cities": [
      "Agra",
      "Aligarh",
      "Ambedkar Nagar",
      "Amethi",
      "Amroha",
      "Auraiya",
      "Ayodhya",
      "Azamgarh",
      "Baghpat",
      "Bahraich",
      "Ballia",
      "Balrampur",
      "Banda",
      "Barabanki",
      "Bareilly",
      "Basti",
      "Bhadohi",
      "Bijnor",
      "Budaun",
      "Bulandshahr",
      "Chandauli",
      "Chitrakoot",
      "Deoria",
      "Etah",
      "Etawah",
      "Farrukhabad",
      "Fatehpur",
      "Firozabad",
      "Gautam Buddha Nagar (Noida)",
      "Ghaziabad",
      "Ghazipur",
      "Gonda",
      "Gorakhpur",
      "Hamirpur",
      "Hapur",
      "Hardoi",
      "Hathras",
      "Jalaun",
      "Jaunpur",
      "Jhansi",
      "Kannauj",
      "Kanpur Dehat",
      "Kanpur Nagar",
      "Kasganj",
      "Kaushambi",
      "Kheri",
      "Kushinagar",
      "Lalitpur",
      "Lucknow",
      "Maharajganj",
      "Mahoba",
      "Mainpuri",
      "Mathura",
      "Mau",
      "Meerut",
      "Mirzapur",
      "Moradabad",
      "Muzaffarnagar",
      "Pilibhit",
      "Pratapgarh",
      "Prayagraj",
      "Raebareli",
      "Rampur",
      "Saharanpur",
      "Sambhal",
      "Sant Kabir Nagar",
      "Shahjahanpur",
      "Shamli",
      "Shravasti",
      "Siddharthnagar",
      "Sitapur",
      "Sonbhadra",
      "Sultanpur",
      "Unnao",
      "Varanasi"
    ]
  },
  "Uttarakhand": {
    "prefixes": [
      "246",
      "247",
      "248",
      "249",
      "262",
      "263"
    ],
    "cities": [
      "Almora",
      "Bageshwar",
      "Chamoli",
      "Champawat",
      "Dehradun",
      "Haridwar",
      "Nainital",
      "Pauri Garhwal",
      "Pithoragarh",
      "Rudraprayag",
      "Tehri Garhwal",
      "Udham Singh Nagar",
      "Uttarkashi",
      "Rishikesh",
      "Roorkee"
    ]
  },
  "West Bengal": {
    "prefixes": [
      "70",
      "71",
      "72",
      "73",
      "74"
    ],
    "cities": [
      "Alipurduar",
      "Bankura",
      "Birbhum",
      "Cooch Behar",
      "Dakshin Dinajpur",
      "Darjeeling",
      "Hooghly",
      "Howrah",
      "Jalpaiguri",
      "Jhargram",
      "Kalimpong",
      "Kolkata",
      "Malda",
      "Murshidabad",
      "Nadia",
      "North 24 Parganas",
      "Paschim Bardhaman",
      "Paschim Medinipur",
      "Purba Bardhaman",
      "Purba Medinipur",
      "Purulia",
      "Siliguri",
      "South 24 Parganas",
      "Uttar Dinajpur"
    ]
  }
};

  // Find state by PIN code prefix
  function detectStateByPin(pin) {
    pin = (pin || '').trim();
    if (!/^[1-9]\d{5}$/.test(pin)) return null;

    const pre3 = pin.substring(0, 3);
    const pre2 = pin.substring(0, 2);

    // Check 3-digit prefixes first
    for (const [state, info] of Object.entries(INDIA_GEO_DATA)) {
      if (info.prefixes.some(p => p.length === 3 && p === pre3)) {
        return state;
      }
    }
    // Check 2-digit prefixes
    for (const [state, info] of Object.entries(INDIA_GEO_DATA)) {
      if (info.prefixes.some(p => p.length === 2 && p === pre2)) {
        return state;
      }
    }
    return null;
  }

  // Validate PIN code against state
  function validatePinCode(pin, selectedState) {
    pin = (pin || '').trim();
    if (!pin) return { valid: false, error: 'PIN code is required.' };
    if (!/^[1-9]\d{5}$/.test(pin)) {
      return { valid: false, error: 'PIN code must be a valid 6-digit number.' };
    }

    const detected = detectStateByPin(pin);

    if (selectedState && INDIA_GEO_DATA[selectedState]) {
      const pre3 = pin.substring(0, 3);
      const pre2 = pin.substring(0, 2);
      const statePrefixes = INDIA_GEO_DATA[selectedState].prefixes;

      const matched = statePrefixes.some(p => p === pre3 || p === pre2);
      if (!matched) {
        let err = `PIN code ${pin} does not belong to ${selectedState}`;
        if (detected) err += ` (it matches ${detected})`;
        err += '. Please verify.';
        return { valid: false, error: err, detectedState: detected };
      }
    }

    return { valid: true, error: '', detectedState: detected };
  }

  // Setup Indian Phone Input with prefilled +91 and strict formatting
  function setupIndianPhoneInput(input) {
    if (!input) return;

    if (!input.value || !input.value.startsWith('+91')) {
      input.value = '+91 ';
    }

    input.setAttribute('maxlength', '15'); // '+91 9XXXXXXXXX'
    input.setAttribute('placeholder', '+91 9XXXXXXXXX');
    input.setAttribute('autocomplete', 'tel');

    // Prevent cursor or backspace from wiping '+91 '
    input.addEventListener('keydown', function(e) {
      const val = this.value;
      // If user presses backspace and cursor is at position <= 4
      if (e.key === 'Backspace' && this.selectionStart <= 4 && this.selectionEnd <= 4) {
        e.preventDefault();
      }
    });

    input.addEventListener('input', function() {
      let v = this.value;
      if (!v.startsWith('+91')) {
        // Strip non-digits
        let digits = v.replace(/\D/g, '');
        if (digits.startsWith('91')) {
          digits = digits.substring(2);
        }
        v = '+91 ' + digits;
      } else {
        let after = v.substring(3).replace(/\D/g, '');
        if (after.length > 10) after = after.substring(0, 10);
        v = '+91 ' + after;
      }
      this.value = v;

      // Realtime validation feedback
      const phoneDigits = v.substring(4).replace(/\D/g, '');
      if (phoneDigits.length === 10) {
        if (/^[6-9]/.test(phoneDigits)) {
          this.setCustomValidity('');
          this.classList.remove('is-invalid');
          this.classList.add('is-valid');
        } else {
          this.setCustomValidity('Indian mobile numbers must start with 6, 7, 8, or 9.');
          this.classList.add('is-invalid');
          this.classList.remove('is-valid');
        }
      } else if (phoneDigits.length > 0) {
        this.setCustomValidity('Please enter a 10-digit mobile number.');
        this.classList.remove('is-valid');
      } else {
        this.setCustomValidity('');
        this.classList.remove('is-valid', 'is-invalid');
      }
    });

    input.addEventListener('focus', function() {
      if (!this.value || this.value.trim() === '+91') {
        this.value = '+91 ';
      }
      // Place cursor at end
      setTimeout(() => {
        if (this.setSelectionRange) {
          const len = this.value.length;
          this.setSelectionRange(len, len);
        }
      }, 10);
    });

    input.addEventListener('blur', function() {
      if (this.value.trim() === '+91') {
        this.value = '+91 ';
      }
    });
  }

  // Setup Email Validation
  function setupEmailValidation(input, errorFeedbackEl, isRequired = true) {
    if (!input) return;

    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    function validate() {
      const val = input.value.trim();
      if (!val) {
        if (isRequired) {
          input.setCustomValidity('Email address is required.');
          input.classList.add('is-invalid');
          input.classList.remove('is-valid');
          if (errorFeedbackEl) errorFeedbackEl.textContent = 'Email address is required.';
          return false;
        } else {
          input.setCustomValidity('');
          input.classList.remove('is-invalid', 'is-valid');
          if (errorFeedbackEl) errorFeedbackEl.textContent = '';
          return true;
        }
      }

      if (!emailRegex.test(val)) {
        input.setCustomValidity('Please enter a valid email address (e.g. name@example.com).');
        input.classList.add('is-invalid');
        input.classList.remove('is-valid');
        if (errorFeedbackEl) errorFeedbackEl.textContent = 'Please enter a valid email address with a proper domain (e.g. name@example.com).';
        return false;
      } else {
        input.setCustomValidity('');
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        if (errorFeedbackEl) errorFeedbackEl.textContent = '';
        return true;
      }
    }

    input.addEventListener('input', validate);
    input.addEventListener('blur', validate);
    return validate;
  }

  // Setup India State, City, PIN code combination
  function setupIndiaStateCityPin(opts) {
    const stateEl = typeof opts.stateEl === 'string' ? document.getElementById(opts.stateEl) : opts.stateEl;
    const cityEl = typeof opts.cityEl === 'string' ? document.getElementById(opts.cityEl) : opts.cityEl;
    const pinEl = typeof opts.pinEl === 'string' ? document.getElementById(opts.pinEl) : opts.pinEl;
    const feedbackEl = typeof opts.feedbackEl === 'string' ? document.getElementById(opts.feedbackEl) : opts.feedbackEl;

    if (!stateEl) return;

    // Populate States if empty
    const currentVal = stateEl.value;
    if (stateEl.options.length <= 1) {
      const existingPlaceholder = (stateEl.options[0] && stateEl.options[0].value === '')
        ? stateEl.options[0].textContent.trim()
        : '';
      const statePlaceholder = opts.statePlaceholder || existingPlaceholder || 'Select State / UT (राज्य चुनें)';
      stateEl.innerHTML = '';
      const defaultOpt = document.createElement('option');
      defaultOpt.value = '';
      defaultOpt.textContent = statePlaceholder;
      stateEl.appendChild(defaultOpt);
      const sortedStates = Object.keys(INDIA_GEO_DATA).sort();
      for (const st of sortedStates) {
        const opt = document.createElement('option');
        opt.value = st;
        opt.textContent = st;
        stateEl.appendChild(opt);
      }
      if (currentVal && INDIA_GEO_DATA[currentVal]) {
        stateEl.value = currentVal;
      }
    }

    function populateCities(selectedState, preselectCity = '') {
      if (!cityEl) return;
      if (!selectedState || !INDIA_GEO_DATA[selectedState]) {
        cityEl.innerHTML = '<option value="">Select City / District (शहर / जिला)</option>';
        return;
      }
      const cities = INDIA_GEO_DATA[selectedState].cities.slice().sort();
      cityEl.innerHTML = '<option value="">Select City / District (शहर / जिला)</option>';
      for (const c of cities) {
        const opt = document.createElement('option');
        opt.value = c;
        opt.textContent = c;
        cityEl.appendChild(opt);
      }
      // Add 'Others' option
      const optOther = document.createElement('option');
      optOther.value = 'Others';
      optOther.textContent = 'Others (अन्य)';
      cityEl.appendChild(optOther);

      if (preselectCity) {
        cityEl.value = preselectCity;
      }
    }

    // State change handler
    stateEl.addEventListener('change', function() {
      populateCities(this.value);
      if (pinEl && pinEl.value.trim().length === 6) {
        validatePin();
      }
    });

    // PIN code validation handler
    function validatePin() {
      if (!pinEl) return true;
      const pin = pinEl.value.trim();
      if (!pin) {
        if (pinEl.hasAttribute('required')) {
          pinEl.setCustomValidity('PIN code is required.');
          pinEl.classList.add('is-invalid');
          pinEl.classList.remove('is-valid');
          if (feedbackEl) { feedbackEl.textContent = 'PIN code is required.'; feedbackEl.className = 'text-danger small mt-1'; }
          return false;
        }
        pinEl.setCustomValidity('');
        pinEl.classList.remove('is-invalid', 'is-valid');
        if (feedbackEl) feedbackEl.textContent = '';
        return true;
      }

      const res = validatePinCode(pin, stateEl.value);

      if (!res.valid) {
        pinEl.setCustomValidity(res.error);
        pinEl.classList.add('is-invalid');
        pinEl.classList.remove('is-valid');
        if (feedbackEl) {
          feedbackEl.textContent = res.error;
          feedbackEl.className = 'text-danger small mt-1';
        }
        return false;
      } else {
        // If state is not selected yet, auto-select detected state!
        if (!stateEl.value && res.detectedState) {
          stateEl.value = res.detectedState;
          populateCities(res.detectedState);
          if (feedbackEl) {
            feedbackEl.textContent = `State auto-selected: ${res.detectedState}`;
            feedbackEl.className = 'text-success small mt-1';
          }
        } else {
          if (feedbackEl) {
            feedbackEl.textContent = 'Valid PIN Code.';
            feedbackEl.className = 'text-success small mt-1';
          }
        }
        pinEl.setCustomValidity('');
        pinEl.classList.remove('is-invalid');
        pinEl.classList.add('is-valid');
        return true;
      }
    }

    if (pinEl) {
      pinEl.setAttribute('maxlength', '6');
      pinEl.setAttribute('pattern', '\\d{6}');
      pinEl.addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').substring(0, 6);
        if (this.value.length === 6) {
          validatePin();
        } else if (this.value.length > 0) {
          this.setCustomValidity('PIN code must be 6 digits.');
          this.classList.remove('is-valid');
          if (feedbackEl) {
            feedbackEl.textContent = `${6 - this.value.length} more digit(s) needed.`;
            feedbackEl.className = 'text-muted small mt-1';
          }
        } else {
          this.setCustomValidity('');
          this.classList.remove('is-valid', 'is-invalid');
          if (feedbackEl) feedbackEl.textContent = '';
        }
      });
      pinEl.addEventListener('blur', validatePin);
    }

    // Initial population if state already has a value
    if (stateEl.value) {
      populateCities(stateEl.value);
    }

    return {
      validatePin,
      populateCities
    };
  }

  // Export to global scope
  window.INDIA_GEO_DATA = INDIA_GEO_DATA;
  window.detectStateByPin = detectStateByPin;
  window.validatePinCode = validatePinCode;
  window.setupIndianPhoneInput = setupIndianPhoneInput;
  window.setupEmailValidation = setupEmailValidation;
  window.setupIndiaStateCityPin = setupIndiaStateCityPin;

})(window);
