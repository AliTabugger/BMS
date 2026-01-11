import React, { useState, useEffect } from "react";
import {
  View,
  Text,
  TextInput,
  StyleSheet,
  TouchableOpacity,
  Alert,
  ScrollView,
  Dimensions,
  Image,
} from "react-native";
import AsyncStorage from "@react-native-async-storage/async-storage";
import { FontAwesome } from "@expo/vector-icons";
import CryptoJS from "crypto-js";
import { IP_LOCAL } from '@env';
import { MaterialCommunityIcons } from "react-native-vector-icons";

const EditProfile = ({ navigation }) => {
  const [username, setUsername] = useState("");
  const [role, setRole] = useState("");
  const [oldPassword, setOldPassword] = useState("");
  const [newPassword, setNewPassword] = useState("");
  const [confirmPassword, setConfirmPassword] = useState("");
  const [hash, setHash] = useState("");
  const [firstName, setFirstName] = useState("");
  const [lastName, setLastName] = useState("");
  const [accountId, setAccountId] = useState(null); // Hold accountId from AsyncStorage

  useEffect(() => {
    // Fetch account ID from AsyncStorage
    const fetchAccountId = async () => {
      try {
        const userSession = await AsyncStorage.getItem("userSession");
        if (userSession) {
          const { account_id } = JSON.parse(userSession);
          setAccountId(account_id); // Set account ID
          fetchProfileData(account_id); // Fetch profile data
        } else {
          Alert.alert("Error", "Failed to retrieve account information.");
        }
      } catch (error) {
        Alert.alert("Error", "Something went wrong while retrieving account data.");
      }
    };

    fetchAccountId();
  }, []);

  // Fetch the user's current username, role, and hash
  const fetchProfileData = async (accountId) => {
    try {
      const response = await fetch(
        `http://192.168.45.141/BMS/accounts/fetch_profile.php?acc_id=${accountId}`
      );
      const data = await response.json();
      if (data.success) {
        setUsername(data.username);
        setFirstName(data.first_name);
        setLastName(data.last_name);
        setRole(data.role_name); // Assuming the role is returned as part of the response
        setHash(data.hash);
      } else {
        Alert.alert("Error", "Failed to fetch profile data.");
      }
    } catch (error) {
      Alert.alert("Error", "Something went wrong while fetching data.");
    }
  };

  const handleSaveChanges = async () => {
    if (!username || !oldPassword || !newPassword || !confirmPassword) {
      Alert.alert("Missing Fields", "All fields are required.");
      return;
    }

    const hashOld = hashOldPassword(oldPassword);

    if (hashOld !== hash) {
      Alert.alert("Wrong Password", "Old passwords do not match.");
      return;
    }

    if (newPassword !== confirmPassword) {
      Alert.alert("Password Mismatch", "New passwords do not match.");
      return;
    }

    try {
      const response = await fetch(
        `http://192.168.45.141/BMS/accounts/update_profile.php`,
        {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            accountId,
            username,
            password: hashNewPassword(newPassword),
          }),
        }
      );

      const data = await response.json();
      if (data.success) {
        Alert.alert("Success", "Profile updated successfully.");
      } else {
        Alert.alert("Error", `Error updating profile: ${data.error}`);
      }
    } catch (error) {
      Alert.alert("Error", "Something went wrong while saving changes.");
    }
  };

  // Utility function to hash passwords (SHA-256 simulation for frontend)
  const hashOldPassword = (password) => {
    // Hash the old password using SHA-256
    return CryptoJS.SHA256(password).toString(CryptoJS.enc.Hex);
  };

  const hashNewPassword = (password) => {
    // Hash the new password using SHA-256
    return CryptoJS.SHA256(password).toString(CryptoJS.enc.Hex);
  };

  return (
    <ScrollView contentContainerStyle={styles.container}>
      <View style={styles.headerBar}>
        {/* Logo */}
        <Image source={require("@/assets/images/Lanao.png")} style={styles.logo} />
        
        {/* Title */}
        <Text style={styles.title}>BMS</Text>
      </View>
      {/* User Header Section */}
      <View style={styles.navBar}>
        <TouchableOpacity onPress={() => navigation.navigate("Charts")}>
          <MaterialCommunityIcons name="gauge" size={20} color="black" />
          <Text style={styles.navText}>Dashboard</Text>
        </TouchableOpacity>
        <TouchableOpacity onPress={() => navigation.navigate("Home")}>
          <FontAwesome name="group" size={20} color="black" />
          <Text style={styles.navText}>Residents</Text>
        </TouchableOpacity>
        <TouchableOpacity onPress={() => handleLogout()}>
          <FontAwesome name="sign-out" size={20} color="black" />
          <Text style={styles.navText}>Logout</Text>
        </TouchableOpacity>
        <TouchableOpacity onPress={() => navigation.navigate("AddResident")}>
          <FontAwesome name="user-plus" size={20} color="black" />
          <Text style={styles.navText}>Add</Text>
        </TouchableOpacity>
        <TouchableOpacity onPress={() => navigation.navigate("EditProfile")}>
          <FontAwesome name="user" size={20} color="black" />
          <Text style={styles.navText}>Profile</Text>
        </TouchableOpacity>
      </View>
      <View style={styles.userHeader}>
        <Text style={styles.userName}><FontAwesome name="user" size={20} color="gold" />  {firstName + " " + lastName}</Text>
        <Text style={styles.userRole}>{role}</Text>
      </View>

      <Text style={styles.header}>Edit Profile</Text>
      <View style={styles.inputGroup}>
        <Text style={styles.label}>Username</Text>
        <TextInput
          style={styles.passwordContainer}
          value={username}
          onChangeText={setUsername}
          placeholder="Enter new username"
        />
      </View>

      <View style={styles.inputGroup}>
        <Text style={styles.label}>Old Password</Text>
        <PasswordInput
          value={oldPassword}
          onChangeText={setOldPassword}
          placeholder="Enter old password"
        />
      </View>

      <View style={styles.inputGroup}>
        <Text style={styles.label}>New Password</Text>
        <PasswordInput
          value={newPassword}
          onChangeText={setNewPassword}
          placeholder="Enter new password"
        />
      </View>

      <View style={styles.inputGroup}>
        <Text style={styles.label}>Confirm New Password</Text>
        <PasswordInput
          value={confirmPassword}
          onChangeText={setConfirmPassword}
          placeholder="Confirm new password"
        />
      </View>

      <TouchableOpacity style={styles.button} onPress={handleSaveChanges}>
        <Text style={styles.buttonText}>Save Changes</Text>
      </TouchableOpacity>
    </ScrollView>
  );
};

const PasswordInput = ({ value, onChangeText, placeholder }) => {
  const [showPassword, setShowPassword] = useState(false);

  return (
    <View style={styles.passwordContainer}>
      <TextInput
        style={styles.input}
        value={value}
        onChangeText={onChangeText}
        secureTextEntry={!showPassword}
        placeholder={placeholder}
      />
      <TouchableOpacity style={styles.eye} onPress={() => setShowPassword(!showPassword)}>
        <FontAwesome
          name={showPassword ? "eye-slash" : "eye"}
          size={20}
          color="#888"
        />
      </TouchableOpacity>
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flexGrow: 1,
    padding: 20,
    backgroundColor: "#f9f9f9",
  },
  userHeader: {
    alignItems: "center",
    marginBottom: 20,
    padding: 20,
    backgroundColor: "rgb(44, 84, 242)",
    borderRadius: 10,
  },
  userName: {
    fontSize: 20,
    fontWeight: "bold",
    color: "#fff",
  },
  userRole: {
    fontSize: 16,
    color: "#f0f0f0",
    backgroundColor: "#ff4d4d",
    width: 352,
    textAlign: "center",
    marginTop: 5,
  },
  header: {
    fontSize: 24,
    fontWeight: "bold",
    marginBottom: 20,
    textAlign: "center",
  },
  inputGroup: {
    marginBottom: 15,
  },
  label: {
    fontSize: 16,
    fontWeight: "bold",
    marginBottom: 5,
  },
  input: {
    backgroundColor: "#fff",
    width: 300,
    borderRadius: 5,
    padding: 10,
    fontSize: 16,
  },
  passwordContainer: {
    flexDirection: "row",
    alignItems: "center",
    borderWidth: 1,
    borderColor: "#ccc",
    borderRadius: 5,
    paddingHorizontal: 10,
    backgroundColor: "#fff",
    width: 340,
  },
  eye: {
    marginLeft: 0,
  },
  button: {
    backgroundColor: "#007BFF",
    borderRadius: 5,
    padding: 15,
    alignItems: "center",
    marginTop: 20,
  },
  buttonText: {
    color: "#fff",
    fontSize: 16,
    fontWeight: "bold",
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
  headerBar: {
        width: Dimensions.get("window").width - 40,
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
});

export default EditProfile;
