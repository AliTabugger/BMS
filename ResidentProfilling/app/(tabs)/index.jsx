import React from "react";
import { NavigationContainer } from "@react-navigation/native";
import { createStackNavigator } from "@react-navigation/stack";
import HomeScreen from "./HomeScreen";
import AddResident from "./add_resident";
import SplashScreen from "./SplashScreen";
import EditResident from "./edit_resident";

const Stack = createStackNavigator();

const App = () => {
  return (
      <Stack.Navigator initialRouteName="SplashScreen" screenOptions={{
        headerShown: false, // Default setting for all screens
      }}>
        <Stack.Screen name="SplashScreen" component={SplashScreen}
        options={{
          headerShown: false,
        }}/>
        <Stack.Screen name="Home" component={HomeScreen} />
        <Stack.Screen name="AddResident"  component={AddResident} options={{ title: "Add Resident" }} />
        <Stack.Screen name="EditResident"  component={EditResident} options={{ title: "Edit Resident" }} />
      </Stack.Navigator>
  );
};

export default App;
