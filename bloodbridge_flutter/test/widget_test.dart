import 'package:flutter_test/flutter_test.dart';

import 'package:bloodbridge_flutter/main.dart';

void main() {
  testWidgets('App starts on splash screen', (WidgetTester tester) async {
    await tester.pumpWidget(const BloodBridgeApp());

    expect(find.text('BloodBridge'), findsOneWidget);
    expect(find.textContaining('Connecting donors'), findsOneWidget);
  });
}
