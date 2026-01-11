import React, { useEffect } from "react";
import { View, Image, Text, StyleSheet } from "react-native";

const SplashScreen = ({ navigation }) => {
  useEffect(() => {
    // Redirect to HomeScreen after 2 seconds
    setTimeout(() => {
      navigation.replace("Charts");
    }, 2000);
  }, [navigation]);

  return (
    <View style={styles.container}>
      <Image source={require("@/assets/images/Lanao.png")} style={styles.logo} />
      <Text style={styles.welcomeText}>Welcome</Text>
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    justifyContent: "center",
    alignItems: "center",
    backgroundColor: "#ffffff", // Set a background color
  },
  logo: {
    width: 200, // Adjust size of your logo
    height: 200,
    resizeMode: "contain",
  },
  welcomeText: {
    marginTop: 20, // Add some spacing above the text
    fontSize: 24, // Adjust font size
    fontWeight: "bold", // Make the text bold
    color: "#333", // Set a text color
  },
});

export default SplashScreen;
