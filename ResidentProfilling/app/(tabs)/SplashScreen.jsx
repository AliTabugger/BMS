import React, { useEffect } from "react";
import { View, Image, StyleSheet } from "react-native";

const SplashScreen = ({ navigation }) => {
  useEffect(() => {
    // Redirect to HomeScreen after 2 seconds
    setTimeout(() => {
      navigation.replace("Home");
    }, 2000);
  }, [navigation]);

  return (
    <View style={styles.container}>
      <Image source={require("@/assets/images/Lanao.png")} style={styles.logo} />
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
});

export default SplashScreen;
