import React, { useEffect, useState } from "react";
import { View, Text, StyleSheet, ScrollView, Dimensions, TouchableOpacity, Image, Alert, } from "react-native";
import { BarChart, PieChart } from "react-native-chart-kit";
import { FontAwesome } from "@expo/vector-icons";
import { MaterialCommunityIcons } from "react-native-vector-icons";
import { IP_LOCAL } from '@env';

const Charts = ({ navigation }) => {
  const [purokData, setPurokData] = useState({ labels: [], data: [] });
  const [disputeData, setDisputeData] = useState([]);
  const [ageData, setAgeData] = useState({ labels: [], data: [] });

  // Fetch data for Residents by Purok
  useEffect(() => {
    fetch(`http://192.168.45.141/BMS/Dashboard/graphs.php`)
      .then((response) => response.json())
      .then((data) => {
        setPurokData({ labels: data.labels, data: data.data });
      })
      .catch((error) => console.error("Error fetching Purok data:", error));
  }, []);

  // Fetch data for Dispute Types
  useEffect(() => {
    fetch(`http://192.168.45.141/BMS/Dashboard/dispute_data.php`)
      .then((response) => response.json())
      .then((data) => {
        // Ensure data values are numbers
        const formattedData = data.labels.map((label, index) => ({
          name: label,
          population: Number(data.data[index]), // Convert to number
          color: ["#FF6384", "#36A2EB", "#FFCE56", "#4BC0C0", "#9966FF"][index % 5],
          legendFontColor: "#7F7F7F",
          legendFontSize: 12,
        }));
  
        // Debug: Log formatted data to verify
        console.log("Formatted Data:", formattedData);
  
        setDisputeData(formattedData);
      })
      .catch((error) => console.error("Error fetching Dispute data:", error));
  }, []);
  
  // Fetch data for Age Distribution
  useEffect(() => {
    fetch(`http://192.168.45.141/BMS/Dashboard/age_distribution.php`)
      .then((response) => response.json())
      .then((data) => {
        setAgeData({ labels: data.labels, data: data.data });
      })
      .catch((error) => console.error("Error fetching Age data:", error));
  }, []);

  const chartConfig = {
    backgroundGradientFrom: "#f7f7f7",
    backgroundGradientTo: "#e5e5e5",
    color: (opacity = 1) => `rgba(26, 115, 232, ${opacity})`,
    labelColor: (opacity = 1) => `rgba(0, 0, 0, ${opacity})`,
    barPercentage: 0.6,
    useShadowColorFromDataset: false,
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
        
        <ScrollView style={styles.container}>
      {/* Residents by Purok Bar Chart */}
      <Text style={styles.chartTitle}>Residents by Purok</Text>
      <ScrollView horizontal>
        <BarChart
          data={{
            labels: purokData.labels,
            datasets: [{ data: purokData.data }],
          }}
          width={Math.max(purokData.labels.length * 70, Dimensions.get("window").width - 40)}
          height={260}
          chartConfig={chartConfig}
          verticalLabelRotation={30}
          style={styles.chartStyle}
        />
      </ScrollView>

      {/* Dispute Types Pie Chart */}
      <Text style={styles.chartTitle}>Dispute Types</Text>
      <PieChart
        data={disputeData}
        width={Dimensions.get("window").width - 20}
        height={220}
        chartConfig={chartConfig}
        accessor={"population"}
        backgroundColor={"transparent"}
        paddingLeft={"15"}
        absolute
        style={styles.chartStyle}
      />

      {/* Age Distribution Bar Chart */}
      <Text style={styles.chartTitle}>Age Distribution of Residents</Text>
      <ScrollView horizontal>
        <BarChart
          data={{
            labels: ageData.labels,
            datasets: [{ data: ageData.data }],
          }}
          width={Math.max(ageData.labels.length * 110, Dimensions.get("window").width )}
          height={275}
          chartConfig={chartConfig}
          verticalLabelRotation={20}
          style={styles.chartStyle}
        />
      </ScrollView>
    </ScrollView>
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

const styles = StyleSheet.create({
  container: {
    flex: 1,
    padding: 10,
    backgroundColor: "#f9f9f9",
  },
  chartTitle: {
    fontSize: 18,
    fontWeight: "bold",
    marginBottom: 10,
    textAlign: "center",
    color: "#333",
  },
  chartStyle: {
    marginVertical: 10,
    borderRadius: 10,
    height: 300
    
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
  headerBar: {
    width: Dimensions.get("window").width - 20,
    height: 40,
    backgroundColor: "rgb(44, 84, 242)", // You can change the background color if needed
    flexDirection: "row",
    alignItems: "center",
    paddingLeft: 10, 
    justifyContent: "left",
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
});

export default Charts;
