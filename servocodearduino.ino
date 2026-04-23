#include <Wire.h>
#include <Servo.h>

Servo myServo;

void setup() {
  myServo.attach(9);
  myServo.write(0);
}

void loop() {
  delay(5000);

  myServo.write(180);
  delay(1000);

   myServo.write(0);
  delay(1000);
}
