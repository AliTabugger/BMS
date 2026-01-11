import React, { useCallback, useState } from "react";
import {
  View,
  Text,
  StyleSheet,
  FlatList,
  TouchableOpacity,
  Dimensions,
  Image,
  Alert,
  TextInput,
} from "react-native";
import { FontAwesome } from "@expo/vector-icons"; // Import FontAwesome icons
import { useFocusEffect } from "@react-navigation/native";
import * as FileSystem from "expo-file-system";
import * as Sharing from "expo-sharing";
import { MaterialCommunityIcons } from "react-native-vector-icons";
import { IP_LOCAL } from '@env';
import { Picker } from '@react-native-picker/picker';

const HomeScreen = ({ navigation }) => {
  const [residents, setResidents] = useState([]);
  const [searchQuery, setSearchQuery] = useState("");
  const [filteredResidents, setFilteredResidents] = useState([]);
  const [ageFilter, setAgeFilter] = useState("all");

  
    
  const calculateAge = (birthdate) => {
    if (!birthdate || birthdate === "N/A") return "N/A";
  
    const birthDate = new Date(birthdate);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDifference = today.getMonth() - birthDate.getMonth();
  
    if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birthDate.getDate())) {
      age--;
    }
  
    return age;
  };
  

  const fetchResidents = async () => {
    try {
      const response = await fetch(
        `http://192.168.45.141/BMS/accounts/mobile_backend.php`
      );
      const result = await response.json();
  
      if (result.success) {
        const formattedData = result.data.map((resident) => ({
          resident_id: resident.resident_id,
          fullName: `${resident.last_name || ""}, ${
            resident.first_name || ""
          } ${resident.middle_name || ""}`.trim(),
          address: resident.address || "N/A",
          purok: `Purok ${resident.purok_ID}`,
          gender: resident?.gender_name || "N/A",
          maritalStatus: resident.marital_name || "N/A",
          birthdate: resident?.birthdate || "N/A",
          occupation: resident.occupation_name || "N/A",
          age: calculateAge(resident.birthdate), // Calculate and add age
        }));
  
        setResidents(formattedData);
        setFilteredResidents(formattedData);
      } else {
        console.error("Error fetching residents:", result.message);
      }
    } catch (error) {
      console.error("Error fetching residents:", error);
    }
  };
  
  const fetchFilteredResidents = async (filterCondition) => {
    try {
      const response = await fetch(
        `http://192.168.45.141/BMS/Resident_Profiling/filter_resident.php?filter=${filterCondition}`
      );
      const result = await response.json();

      if (result.length > 0) {
        const formattedData = result.map((resident) => ({
          resident_id: resident.resident_id,
          fullName: `${resident.last_name || ""}, ${
            resident.first_name || ""
          } ${resident.middle_name ? resident.middle_name.charAt(0) + "." : ""} ${
            resident.suffix_name || ""
          }`.trim(),
          address: "House No. " + resident.address_House_No +  ", Purok " + resident.purok_ID + ", Lanao"|| "N/A",
          purok: `Purok ${resident.purok_ID}`,
          gender: resident.gender_name || "N/A",
          maritalStatus: resident.marital_name || "N/A",
          birthdate: resident.birthdate || "N/A",
          occupation: resident.occupation_name || "N/A",
          age: calculateAge(resident.birthdate),
        }));
        setResidents(formattedData);
        setFilteredResidents(formattedData);
      } else {
        console.warn("No filtered residents found.");
        setResidents([]);
        setFilteredResidents([]);
      }
    } catch (error) {
      console.error("Error fetching filtered residents:", error);
    }
  };

  const handleFilterChange = (value) => {
    setAgeFilter(value);

    let filterCondition = "";
    if (value === "senior") {
      filterCondition = "senior";
    } else if (value === "solo") {
      filterCondition = "solo";
    } else if (value === "student") {
      filterCondition = "student";
    } else {
      // Fetch all residents if "No Filter" is selected
      fetchResidents();
      return;
    }

    // Fetch residents based on the selected filter
    fetchFilteredResidents(filterCondition);
  };
  useFocusEffect(
    useCallback(() => {
      fetchResidents();
    }, [])
  );

  const handleSearch = (query) => {
    setSearchQuery(query);
    const lowercasedQuery = query.toLowerCase();
    const filtered = residents.filter(
      (resident) =>
        resident.fullName.toLowerCase().includes(lowercasedQuery) ||
        resident.address.toLowerCase().includes(lowercasedQuery)
    );
    setFilteredResidents(filtered);
  };

  const showDetails = (resident) => {
    Alert.alert(
      "Resident Details",
      `Full Name: ${resident.fullName}\nAddress: ${resident.address}\nGender: ${resident.gender}\nMarital Status: ${resident.maritalStatus}\nBirthdate: ${resident.birthdate}\nOccupation: ${resident.occupation}\nAge: ${resident.age}`
    );
  };

  const exportToCSV = async () => {
    const csvData = [
      [
        "Last Name",
        "First Name",
        "Purok",
        "Gender",
        "Marital Status",
        "Birthdate",
        "Occupation",
      ],
      ...filteredResidents.map((resident) => [
        resident.fullName,
        resident.purok,
        resident.gender,
        resident.maritalStatus,
        resident.birthdate,
        resident.occupation,
      ]),
    ]
      .map((row) => row.join(","))
      .join("\n");

    const filePath = `${FileSystem.documentDirectory}residents.csv`;

    try {
      await FileSystem.writeAsStringAsync(filePath, csvData);
      await Sharing.shareAsync(filePath, {
        mimeType: "text/csv",
        dialogTitle: "Export Residents",
      });
    } catch (error) {
      console.error("Error exporting CSV:", error);
    }
  };

  const handleLogout = () => {
    Alert.alert("Logout", "Are you sure you want to log out?", [
      { text: "Cancel", style: "cancel" },
      { text: "Logout", onPress: () => navigation.navigate("LoginScreen") },
    ]);
  };

  return (
    <View style={styles.container}>
      <View style={styles.headerBar}>
        {/* Logo */}
        <Image source={require("@/assets/images/Lanao.png")} style={styles.logo} />
        
        {/* Title */}
        <Text style={styles.title}>BMS</Text>
      </View>
      

      {/* Search Bar */}
      <View style={styles.searchExportRow}>
        <TextInput
          style={styles.searchBar}
          placeholder="Search by name or address..."
          value={searchQuery}
          onChangeText={handleSearch}
        />
        
        <TouchableOpacity style={styles.exportButton} onPress={exportToCSV}>
          <Text style={styles.exportButtonText}>Export to CSV</Text>
        </TouchableOpacity>
      </View>

      <Picker
          selectedValue={ageFilter}
          onValueChange={handleFilterChange}
          style={styles.filterDropdown}
        >
          <Picker.Item label="No Filter" value="all" />
          <Picker.Item label="Senior Citizens (60+)" value="senior" />
          <Picker.Item label="Solo Parent" value="solo" />
          <Picker.Item label="Student" value="student" />
        </Picker>

      {/* Table Header */}
      <View style={styles.headerRow}>
        <Text style={styles.headerCell}>Full Name</Text>
        <Text style={styles.headerCell}>Purok</Text>
        <Text style={styles.headerCell}>Gender</Text>
        <Text style={styles.headerCell}>Marital Status</Text>
        <Text style={styles.headerCell}>Actions</Text>
      </View>

      {/* Table Rows */}
      <FlatList
        data={filteredResidents}
        keyExtractor={(item) => item.resident_id.toString()}
        renderItem={({ item }) => (
          <View style={styles.row}>
            <Text style={styles.cell}>{item.fullName}</Text>
            <Text style={styles.cell}>{item.purok}</Text>
            <Text style={styles.cell}>{item.gender}</Text>
            <Text style={styles.cell}>{item.maritalStatus}</Text>
            <View style={styles.actionButtons}>
              <TouchableOpacity
                style={styles.button}
                onPress={() => showDetails(item)} // Pass resident details to the handler
              >
                <Text style={styles.buttonText}>Show</Text>
              </TouchableOpacity>
              <TouchableOpacity
                style={[styles.button, styles.editButton]}
                onPress={() => navigation.navigate("EditResident", { residentId: item.resident_id })}
              >
                <Text style={styles.buttonText}>Edit</Text>
              </TouchableOpacity>
            </View>
          </View>
        )}
      />
      <View style={styles.navBar}>
        <TouchableOpacity onPress={() => navigation.navigate("Charts")}>
          <MaterialCommunityIcons name="gauge" size={20} color="black" />
          <Text style={styles.navText}>Dashboard</Text>
        </TouchableOpacity>
        <TouchableOpacity onPress={() => navigation.navigate("Home")}>
          <FontAwesome name="group" size={20} color="black" />
          <Text style={styles.navText}>Residents</Text>
        </TouchableOpacity>
        <TouchableOpacity onPress={() => navigation.navigate("AddResident")}>
          <FontAwesome name="user-plus" size={20} color="black" />
          <Text style={styles.navText}>Add</Text>
        </TouchableOpacity>
        <TouchableOpacity onPress={() => navigation.navigate("EditProfile")}>
          <FontAwesome name="user" size={20} color="black" />
          <Text style={styles.navText}>Profile</Text>
        </TouchableOpacity>
        <TouchableOpacity onPress={() => handleLogout()}>
          <FontAwesome name="sign-out" size={20} color="black" />
          <Text style={styles.navText}>Logout</Text>
        </TouchableOpacity>
      </View>
    </View>
  );
};

export default HomeScreen;

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: "#f9f9f9",
  },
  navBar: {
    flexDirection: "row",
    justifyContent: "space-around",
    alignItems: "center",
    paddingVertical: 10,
    backgroundColor: "transparent",
    borderBottomWidth: 1,
    borderBottomColor: "#ccc",
  },
  navText: {
    fontSize: 12,
    textAlign: "center",
  },
  searchExportRow: {
    flexDirection: "row",
    margin: 10,
  },
  searchBar: {
    flex: 1,
    borderColor: "#ccc",
    borderWidth: 1,
    borderRadius: 5,
    padding: 10,
  },
  exportButton: {
    backgroundColor: "#007bff",
    padding: 10,
    marginLeft: 10,
    borderRadius: 5,
  },
  exportButtonText: {
    color: "white",
  },
  headerRow: {
    flexDirection: "row",
    borderBottomWidth: 1,
    borderBottomColor: "#ccc",
    padding: 10,
  },
  headerCell: {
    flex: 1,
    textAlign: "center",
    fontWeight: "bold",
  },
  row: {
    flexDirection: "row",
    borderBottomWidth: 1,
    borderBottomColor: "#ccc",
    padding: 10,
  },
  cell: {
    flex: 1,
    textAlign: "center",
  },
  button: {
    backgroundColor: "#007bff",
    padding: 5,
    borderRadius: 5,
    marginHorizontal: 5,
  },
  editButton: {
    backgroundColor: "#ff4d4d",
  },
  buttonText: {
    color: "white",
    textAlign: "center",
  },
  headerBar: {
      width: Dimensions.get("window").width - 20,
      height: 40,
      backgroundColor: "rgb(44, 84, 242)", // You can change the background color if needed
      flexDirection: "row",
      alignItems: "center",
      paddingLeft: 10, 
      justifyContent: "left",
      marginLeft: 10, 
    },
    logo: {
      width: 30,
      height: 30,
      resizeMode: "contain",
      marginRight: 10, // Space between the logo and the title
    },
    title: {
      fontSize: 20,
      fontWeight: "bold",
      color: "#FFFFFF", // White text
    },
    filterDropdown: {
      width: 200,
      height: 60,
      borderWidth: 1,
      borderColor: "black",
      borderRadius: 5,
    },
});
