// Step 1: Create the Vehicle class
class Vehicle {
    constructor(brand, year) {
        this.brand = brand;
        this.year = year;
    }

    getDetails() {
        return `This is a ${this.brand} from ${this.year}.`;
    }
}

// Step 2: Create the Car subclass extending Vehicle
class Car extends Vehicle {
    constructor(brand, year, type) {
        super(brand, year);
        this.type = type;
    }

    // Step 3: Override the getDetails() method
    getDetails() {
        return `This is a ${this.brand} from ${this.year}. It is a ${this.type} car.`;
    }
}

// Step 5: Create an instance of Car and test the methods
const myCar = new Car("Toyota", 2024, "Hilux");

console.log(myCar.getDetails()); // Output: This is a Toyota from 2022. It is a Sedan car.
