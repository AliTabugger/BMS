import React, { useEffect, useState } from 'react';
import {
    View,
    Text,
    TextInput,
    ScrollView,
    Platform,
    Button,
    Alert,
    StyleSheet,
    Pressable,
} from 'react-native';
import { useNavigation } from '@react-navigation/native';
import { Picker } from '@react-native-picker/picker';
import DateTimePicker from '@react-native-community/datetimepicker';
import { IP_LOCAL } from '@env';

const EditResident = ({ route }) => {
    const navigation = useNavigation();
    const { residentId } = route.params; // Assuming the resident ID is passed via route params
    const [formData, setFormData] = useState({
        resID: '',
        firstName: '',
        middleName: '',
        lastName: '',
        suffix: '1',
        sex: '1',
        birthdate: '',
        civilStatus: '1',
        contact: '',
        citizenship: 'Filipino',
        religion: '1',
        occupation: '1',
        otherOccupation: '',
        occupationStatus: '1',
        UnitRoomFloor: '',
        BuildingName: '',
        Lot: '',
        block: '',
        phase: '',
        houseNumber: '',
        Street: '',
        subdivision: '',
        PurokNumber: '1',
        AddressType: '1',
        status: '',
    });

    const [date, setDate] = useState(new Date());
    const [showPicker, setShowPicker] = useState(false);

    useEffect(() => {
        // Fetch resident data when the component mounts
        const fetchResidentData = async () => {
            try {
                const response = await fetch(
                    `http://192.168.45.141/BMS/Resident_Profiling/resident_update.php?resident_id=${residentId}`
                );
                const data = await response.json();
                if (response.ok) {
                    // Prefill formData with the fetched data
                    setFormData({
                        ...formData,
                        resID: data.resident_id ?? '',
                        firstName: data.first_name ?? '',
                        middleName: data.middle_name ?? '',
                        lastName: data.last_name ?? '',
                        suffix: data.suffix ?? '',
                        sex: data.gender_id ?? '',
                        birthdate: data.birthday ?? '',
                        civilStatus: data.status ?? '',
                        contact: data.phone ?? '',
                        citizenship: data.citizenship ?? '',
                        religion: data.religion ?? '',
                        occupation: data.occupation ?? '',
                        otherOccupation: data.other_occupation ?? '',
                        occupationStatus: data.occupation_status ?? '',
                        UnitRoomFloor: data.address.unit_room_floor ?? '',
                        BuildingName: data.address.building_name ?? '',
                        Lot: data.address.lot_number ?? '',
                        block: data.address.block_number ?? '',
                        phase: data.address.phase_number ?? '',
                        houseNumber: data.address.house_number ?? '',
                        Street: data.address.street_name ?? '',
                        subdivision: data.address.subdivision ?? '',
                        PurokNumber: data.address.purok ?? '',
                        AddressType: data.address.address_type ?? '',
                        status: data.resident_status ?? ''

                    });
                    setDate(new Date(data.birthday)); // Update date picker with the birthdate
                } else {
                    Alert.alert('Error', 'Failed to fetch resident data');
                }
            } catch (error) {
                Alert.alert('Error', `Error fetching resident data: ${error}`);
            }
        };

        fetchResidentData();
    }, [residentId]);

    const toggleDatePicker = () => {
        setShowPicker(!showPicker);
    };

    const onChange = (event, selectedDate) => {
        if (selectedDate) {
            setDate(selectedDate);
            handleInputChange('birthdate', selectedDate.toISOString().split('T')[0]);
            if (Platform.OS === 'android') {
                toggleDatePicker();
            }
        } else {
            toggleDatePicker();
        }
    };

    const handleInputChange = (name, value) => {
        setFormData({
            ...formData,
            [name]: value,
        });
    };

    const handleSubmit = async () => {
        try {
            const response = await fetch(
                `http://192.168.45.141/BMS/Resident_Profiling/update_mobile.php`,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({ ...formData, residentId }).toString(),
                }
            );

            const result = await response.text();
            if (response.ok) {
                Alert.alert('Success', result, [
                    { text: 'OK', onPress: () => navigation.replace("Home") },
                ]);
            } else {
                Alert.alert('Error', result);
            }
        } catch (error) {
            Alert.alert('Error', `An error occurred while updating the data. ${error}`);
        }
    };

    return (
        <View style={styles.container}>
            <Text style={styles.header}>Edit Resident</Text>
            <ScrollView contentContainerStyle={styles.scrollContainer}>
            <View style={styles.container}>
            

            <Text style={styles.label}>First Name:</Text>
            <TextInput
                style={styles.input}
                placeholder="First Name"
                value={formData.firstName}
                onChangeText={(value) => handleInputChange('firstName', value)}
            />
            <Text style={styles.label}>Middle Name:</Text>
            <TextInput
                style={styles.input}
                placeholder="Middle Name"
                value={formData.middleName}
                onChangeText={(value) => handleInputChange('middleName', value)}
            />
            <Text style={styles.label}>Last Name:</Text>
            <TextInput
                style={styles.input}
                placeholder="Last Name"
                value={formData.lastName}
                onChangeText={(value) => handleInputChange('lastName', value)}
            />

            <Text style={styles.label}>Suffix</Text>
            <Picker
                style={styles.picker}
                selectedValue={formData.suffix}
                onValueChange={(value) => handleInputChange('suffix', value)}
            >
                <Picker.Item label="N/A" value="1" />
                <Picker.Item label="Jr." value="2" />
                <Picker.Item label="Sr." value="3" />
                <Picker.Item label="II" value="4" />
                <Picker.Item label="III" value="5" />
            </Picker>

            <Text style={styles.label}>Sex</Text>
            <Picker
                style={styles.picker}
                selectedValue={formData.sex}
                onValueChange={(value) => handleInputChange('sex', value)}
            >
                <Picker.Item label="Male" value="1" />
                <Picker.Item label="Female" value="2" />
            </Picker>

            
            <Text style={styles.label}>Birthdate</Text>
            {showPicker && (
                <DateTimePicker
                value={date}
                mode="date"
                display="spinner"
                onChange={onChange}
            />
            )}

            {!showPicker && (
            <Pressable
            onPress={toggleDatePicker}
            >
                
                <TextInput
                style={styles.input}
                placeholder="Sat Aug 21 2004"
                value={date ? date.toDateString() : ''}
                editable={false}
/>

            </Pressable>
            )}

            <Text style={styles.label}>Marital Status</Text>
            <Picker
                style={styles.picker}
                selectedValue={formData.civilStatus}
                onValueChange={(value) => handleInputChange('civilStatus', value)}
            >
                <Picker.Item label="Single" value="1" />
                <Picker.Item label="Married." value="2" />
                <Picker.Item label="Widow/er" value="3" />
                <Picker.Item label="Legally Separated" value="4" />
                <Picker.Item label="Annulled" value="5" />
            </Picker>

            <Text style={styles.label}>Contact:</Text>
            <TextInput
                style={styles.input}
                placeholder="Contact"
                value={formData.contact}
                onChangeText={(value) => handleInputChange('contact', value)}
            />

            <Text style={styles.label}>Citizenship</Text>
             <Picker
                style={styles.picker}
                selectedValue={formData.citizenship}
                onValueChange={(value) => handleInputChange('citizenship', value)}
            >
                <Picker.Item label="Filipino" value="Filipino" />
                <Picker.Item label="Other" value="Other" />
            </Picker>

            <Text style={styles.label}>Religion</Text>
            <Picker
                style={styles.picker}
                selectedValue={formData.religion}
                onValueChange={(value) => handleInputChange('religion', value)}
            >
                <Picker.Item label="Ang Dating Daan" value="1" />
                <Picker.Item label="Baptist" value="2" />
                <Picker.Item label="Born Again" value="3" />
                <Picker.Item label="Buddhism" value="4" />
                <Picker.Item label="Roman Catholic" value="5" />
                <Picker.Item label="Christian Protestant" value="6" />
                <Picker.Item label="Iglesia Ni Kristo" value="7" />
                <Picker.Item label="Islam" value="8" />
                <Picker.Item label="Jehovah Witness" value="9" />
                <Picker.Item label="Seventh Day Adventist" value="10" />
                <Picker.Item label="Other" value="11" />
            </Picker>

            <Text style={styles.label}>Occupation</Text>
            <Picker
                style={styles.picker}
                selectedValue={formData.occupation}
                onValueChange={(value) => handleInputChange('occupation', value)}
            >
                <Picker.Item label="Barangay Official" value="14" />
                <Picker.Item label="Doctor" value="12" />
                <Picker.Item label="Driver" value="4" />
                <Picker.Item label="Factory Worker" value="10" />
                <Picker.Item label="HouseKeeper" value="3" />
                <Picker.Item label="Laborer" value="6" />
                <Picker.Item label="Nurse" value="11" />
                <Picker.Item label="OFW" value="9" />
                <Picker.Item label="Pastor" value="7" />
                <Picker.Item label="Retiree" value="8" />
                <Picker.Item label="Student" value="1" />
                <Picker.Item label="Teacher" value="2" />
                <Picker.Item label="Technician" value="13" />
                <Picker.Item label="Vendor" value="5" />
                <Picker.Item label="Other" value="other" />
            </Picker>

            <Text style={styles.label}>Occupation Status</Text>
            <Picker
                style={styles.picker}
                selectedValue={formData.occupationStatus}
                onValueChange={(value) => handleInputChange('occupationStatus', value)}
            >
                <Picker.Item label="Employed" value="1" />
                <Picker.Item label="Employed Private" value="2" />
                <Picker.Item label="Employed Government" value="3" />
                <Picker.Item label="Overseas Filipino Worker (OFW)" value="4" />
                <Picker.Item label="Self-Employed (SE)" value="5" />
                <Picker.Item label="Unemployed" value="6" />
            </Picker>

            <Text style={styles.title}>Address</Text>

            <TextInput
                style={styles.input}
                placeholder="Unit/Room/Floor"
                value={formData.UnitRoomFloor}
                onChangeText={(value) => handleInputChange('UnitRoomFloor', value)}
            />
            <TextInput
                style={styles.input}
                placeholder="Building Name"
                value={formData.BuildingName}
                onChangeText={(value) => handleInputChange('BuildingName', value)}
            />
            <TextInput
                style={styles.input}
                placeholder="Lot"
                value={formData.Lot}
                onChangeText={(value) => handleInputChange('Lot', value)}
            />
            <TextInput
                style={styles.input}
                placeholder="Block"
                value={formData.block}
                onChangeText={(value) => handleInputChange('block', value)}
            />
            <TextInput
                style={styles.input}
                placeholder="Phase"
                value={formData.phase}
                onChangeText={(value) => handleInputChange('phase', value)}
            />
            <TextInput
                style={styles.input}
                placeholder="House Number"
                value={formData.houseNumber}
                onChangeText={(value) => handleInputChange('houseNumber', value)}
            />
            <TextInput
                style={styles.input}
                placeholder="Street"
                value={formData.Street}
                onChangeText={(value) => handleInputChange('Street', value)}
            />
            <TextInput
                style={styles.input}
                placeholder="subdivision" // New Subdivision field
                value={formData.Subdivision}
                onChangeText={(value) => handleInputChange('subdivision', value)}
            />

                <Text style={styles.label}>Purok*</Text>
                <Picker
                
                    style={styles.picker}
                    selectedValue={formData.PurokNumber}
                    onValueChange={(value) => handleInputChange('PurokNumber', value)}
                >
                    
                    <Picker.Item label="1" value="1" />
                    <Picker.Item label="2" value="2" />
                    <Picker.Item label="3" value="3" />
                    <Picker.Item label="4" value="4" />
                    <Picker.Item label="5" value="5" />
                    <Picker.Item label="6" value="6" />
                    <Picker.Item label="7" value="7" />
                    <Picker.Item label="8" value="8" />
                </Picker>
            </View>

            <Text style={styles.label}>Select Status:</Text>
            <Picker
                style={styles.picker}
                selectedValue={formData.status}
                onValueChange={(value) => handleInputChange('status', value)}
            >
                <Picker.Item label="Active" value="active" />
                <Picker.Item label="Inactive" value="inactive" />
            </Picker>

            {/* Address Type Picker */}
            <View style={styles.formField}>
                <Text style={styles.label}>Address Type*</Text>
                <Picker
                    style={styles.picker}
                    selectedValue={formData.AddressType}
                    onValueChange={(value) => handleInputChange('AddressType', value)}
                >
                    <Picker.Item label="Permanent" value="1" />
                    <Picker.Item label="Present" value="2" />
                    <Picker.Item label="Birthplace" value="3" />
                </Picker>
            





            

            <Button title="Submit" onPress={handleSubmit} />

            <Button title="Back" color="gray" onPress={() => navigation.goBack()} />
            </View>
            </ScrollView>
        </View>
        
    );
};

const styles = StyleSheet.create({
    container: {
        flex: 1,
        padding: 20,
    },
    header: {
        fontSize: 20,
        fontWeight: 'bold',
        marginBottom: 10,
    },
    scrollContainer: {
        flexGrow: 1,
    },
    input: {
        height: 40,
        borderColor: 'gray',
        borderWidth: 1,
        marginBottom: 10,
        paddingHorizontal: 10,
    },
    label: {
        fontWeight: 'bold',
        marginBottom: 5,
    },
    picker: {
        height: 50,
        borderColor: '#555',
        borderWidth: 1,
        borderRadius: 5,
        paddingLeft: 10,
        marginTop: 0, // No margin at the top to make it close to the above element
    },
});

export default EditResident;
