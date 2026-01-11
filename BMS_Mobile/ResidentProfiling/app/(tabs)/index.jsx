import React from "react";
import { createStackNavigator } from "@react-navigation/stack";
import HomeScreen from "./HomeScreen";
import AddResident from "./add_resident";
import SplashScreen from "./SplashScreen";
import EditResident from "./edit_resident";
import LoginScreen from "./Login";
import Charts from "./charts";
import EditProfile from "./UpdateProfile";


const Stack = createStackNavigator();

const App = () => {
  return (
    <Stack.Navigator
      initialRouteName="LoginScreen"
      screenOptions={{
        headerShown: false, // Hide header for all screens by default
      }}
    >
      <Stack.Screen
        name="LoginScreen"
        component={LoginScreen}
      />
      <Stack.Screen
        name="Charts"
        component={Charts}
      />
      <Stack.Screen
        name="EditProfile"
        component={EditProfile}
      />
      <Stack.Screen
        name="SplashScreen"
        component={SplashScreen}
      />
      <Stack.Screen
        name="Home"
        component={HomeScreen}
      />
      <Stack.Screen
        name="AddResident"
        component={AddResident}
        options={{ title: "Add Resident", headerShown: true }} // Show header with custom title
      />
      <Stack.Screen
        name="EditResident"
        component={EditResident}
        options={{ title: "Edit Resident", headerShown: true }} // Show header with custom title
      />
    </Stack.Navigator>
  );
};

export default App;
